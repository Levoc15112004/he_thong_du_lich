<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WanderlustSystemTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * TC01: Kiểm thử trang chủ tải thành công (HTTP 200)
     */
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    /**
     * TC02: Kiểm thử trang danh sách tour tải thành công
     */
    public function test_all_tours_page_loads_successfully(): void
    {
        $response = $this->get('/tours');
        $response->assertStatus(200);
    }

    /**
     * TC03: Kiểm thử tìm kiếm tour theo từ khóa không tồn tại trả về thông báo phù hợp
     */
    public function test_search_non_existent_tour_shows_empty_message(): void
    {
        $response = $this->get('/tim-kiem-tour?keyword=KhongTonTaiXYZ123');
        $response->assertStatus(200);
        $response->assertSee('Không tìm thấy');
    }

    /**
     * TC04: Kiểm thử API Chatbot AI phản hồi hợp lệ
     */
    public function test_chatbot_api_returns_valid_json_reply(): void
    {
        $response = $this->postJson('/api/chat', [
            'message' => 'Có tour Đà Lạt dưới 3 triệu nào?',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'reply', 'message']);
    }

    /**
     * TC05: Kiểm thử phân quyền - Khách chưa đăng nhập không thể truy cập trang Admin
     */
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertStatus(302);
    }

    /**
     * TC06: Kiểm thử khách chưa đăng nhập không thể truy cập trang Tour của tôi
     */
    public function test_guest_cannot_access_my_booked_tours(): void
    {
        $response = $this->get('/my-tours');
        $response->assertStatus(302);
    }

    /**
     * TC07: Kiểm thử API Health Check hoạt động bình thường
     */
    public function test_health_endpoint_returns_healthy(): void
    {
        $response = $this->getJson('/health');
        $response->assertStatus(200)
            ->assertJson(['status' => 'healthy']);
    }
}
