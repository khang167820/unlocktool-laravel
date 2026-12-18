<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeoArchitectureUpgradeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('blog_ratings');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('seo_redirects');
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('blog_ratings');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('seo_redirects');
        parent::tearDown();
    }

    private function createBlogTables(): void
    {
        Schema::create('blog_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 500);
            $table->string('slug', 500);
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('image', 500)->nullable();
            $table->string('og_image', 500)->nullable();
            $table->string('canonical_url', 500)->nullable();
            $table->string('schema_type', 50)->default('Article');
            $table->text('schema_json')->nullable();
            $table->string('category', 100)->default('Hướng Dẫn');
            $table->string('author', 100)->nullable();
            $table->string('status', 20)->default('published');
            $table->integer('views')->default(0);
            $table->string('meta_title', 500)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 500)->nullable();
            $table->string('focus_keyword', 200)->nullable();
            $table->string('robots_meta', 100)->default('index, follow');
            $table->boolean('is_cornerstone')->default(false);
            $table->timestamps();
        });
    }

    public function test_blog_redirects_have_zero_multi_hop_chains(): void
    {
        $redirects = (array) config('seo.blog_redirects', []);
        $this->assertNotEmpty($redirects);

        foreach ($redirects as $sourceSlug => $targetPath) {
            if (str_starts_with($targetPath, '/blog/')) {
                $targetSlug = substr($targetPath, strlen('/blog/'));
                $chainedTo = $redirects[$targetSlug] ?? '';
                $this->assertArrayNotHasKey(
                    $targetSlug,
                    $redirects,
                    "Redirect chain detected: {$sourceSlug} -> {$targetPath} -> {$chainedTo}"
                );
            }
        }
    }

    public function test_public_prefix_seo_urls_redirect_301_to_clean_canonical_paths(): void
    {
        $this->get('/public/gioi-thieu')
            ->assertStatus(301)
            ->assertRedirect(url('/gioi-thieu'));

        $this->get('/public/blog')
            ->assertStatus(301)
            ->assertRedirect(url('/blog'));
    }

    public function test_about_and_author_eeat_pages_render_and_appear_in_pages_sitemap(): void
    {
        $this->createBlogTables();

        $this->get('/gioi-thieu')
            ->assertOk()
            ->assertSee('Trần Kế Khang')
            ->assertSee('Thanh Tài')
            ->assertSee('https://www.facebook.com/trankekhang07082000/', false)
            ->assertSee('"@type":"AboutPage"', false);

        $this->get('/tac-gia/tran-ke-khang')
            ->assertOk()
            ->assertSee('Trần Kế Khang')
            ->assertSee('"@type":"ProfilePage"', false)
            ->assertSee('https://www.facebook.com/trankekhang07082000/', false);

        $this->get('/blog/gioi-thieu-website')
            ->assertStatus(301)
            ->assertRedirect('/gioi-thieu');

        $this->get('/sitemap-pages.xml')
            ->assertOk()
            ->assertSee('/gioi-thieu', false)
            ->assertSee('/tac-gia/tran-ke-khang', false);
    }

    public function test_blog_show_preserves_updated_at_strips_duplicate_toc_and_emits_eeat_schema(): void
    {
        $this->createBlogTables();

        $originalUpdatedAt = '2026-06-15 08:30:00';

        DB::table('blog_posts')->insert([
            [
                'title' => 'Tải UnlockTool Mới Nhất',
                'slug' => 'tai-unlocktool',
                'content' => '<p>Hướng dẫn tải chính thức.</p>',
                'category' => 'Hướng Dẫn',
                'author' => 'UnlockTool.us Team',
                'status' => 'published',
                'views' => 10,
                'focus_keyword' => 'tải unlocktool',
                'created_at' => '2026-05-01 10:00:00',
                'updated_at' => $originalUpdatedAt,
            ],
            [
                'title' => 'Hướng Dẫn Xóa FRP Samsung | Thuetaikhoan.net',
                'slug' => 'xoa-frp-test',
                'content' => '<!-- Table of Contents --><div class="toc-box"><h4>Mục lục cũ</h4></div>'
                    . '<h2>1. Tải UnlockTool bản chuẩn</h2>'
                    . '<p>Trước tiên bạn cần tải unlocktool về máy tính Windows và xem <a href="https://www.unlocktool.us/blog/unlocktool-driver">driver</a>.</p>'
                    . '<h2>2. Kết nối điện thoại</h2><p>Cắm cáp USB.</p>'
                    . '<h2>3. Mở khóa FRP</h2><p>Nhấn Erase FRP.</p>',
                'category' => 'Samsung',
                'author' => 'UnlockTool.us Team',
                'status' => 'published',
                'views' => 100,
                'focus_keyword' => 'xóa frp samsung',
                'created_at' => '2026-05-10 09:00:00',
                'updated_at' => $originalUpdatedAt,
            ],
        ]);

        $res = $this->get('/blog/xoa-frp-test');
        $res->assertOk()
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('https://www.facebook.com/trankekhang07082000/', false)
            ->assertSee('id="blog-author-bio"', false)
            ->assertDontSee('Mục lục cũ')
            ->assertDontSee('Thuetaikhoan.net')
            ->assertSee('href="/blog/cai-driver-unlocktool"', false);

        // Internal link MUST NOT be injected inside the <h2> heading
        $html = $res->getContent();
        $this->assertMatchesRegularExpression('~<h2[^>]*>1\.\s*Tải UnlockTool bản chuẩn</h2>~u', (string) $html);

        // Views incremented by 1 while updated_at remained strictly unchanged
        $updatedRow = DB::table('blog_posts')->where('slug', 'xoa-frp-test')->first();
        $this->assertSame(101, (int) $updatedRow->views);
        $this->assertSame($originalUpdatedAt, (string) $updatedRow->updated_at);

        // Query-string category URL redirects 301 to canonical /blog/category/{category}
        $this->get('/blog?category=Samsung')
            ->assertStatus(301)
            ->assertRedirect(route('blog.category', ['category' => 'Samsung']));
    }
}
