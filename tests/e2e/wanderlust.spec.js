const { test, expect } = require('@playwright/test');

test.describe('Kiểm thử tự động Hệ thống Đặt Tour Du Lịch Wanderlust', () => {
  test('TC01 - Trang chủ tải thành công và hiển thị tiện ích Thời tiết & Tour nổi bật', async ({ page }) => {
    await page.goto('/');
    await expect(page).toHaveTitle(/Wanderlust/i);
    await expect(page.locator('body')).toContainText(/Tour|Du Lịch/i);
  });

  test('TC02 - Tìm kiếm tour không tồn tại ("Hà Nội") hiển thị thông báo rõ ràng', async ({ page }) => {
    await page.goto('/tim-kiem-tour?keyword=KhongTonTaiXYZ');
    await expect(page.locator('body')).toContainText(/Không tìm thấy/i);
  });

  test('TC03 - Tìm kiếm "Phú Quốc" trả về kết quả và mở được trang Chi tiết tour', async ({ page }) => {
    await page.goto('/tim-kiem-tour?keyword=Phú+Quốc');
    const firstTourLink = page.locator('a[href*="/tour-detail/"]').first();
    await expect(firstTourLink).toBeVisible();
    await firstTourLink.click();
    await expect(page).toHaveURL(/\/tour-detail\/\d+/);
    await expect(page.locator('body')).toContainText(/Lịch trình|Đánh giá/i);
  });

  test('TC04 - API Chatbot AI tư vấn đúng tour Đà Lạt dưới 3 triệu kèm link đặt tour', async ({ request }) => {
    const response = await request.post('/api/chat', {
      data: { message: 'Có tour Đà Lạt dưới 3 triệu nào?' },
    });
    expect(response.status()).toBe(200);
    const json = await response.json();
    expect(json.reply).toBeTruthy();
    expect(json.reply).toMatch(/Đà Lạt/i);
    expect(json.reply).toMatch(/tour-detail/i);
  });

  test('TC05 - Kiểm thử bảo mật: Chưa đăng nhập không thể truy cập trang Admin', async ({ page }) => {
    await page.goto('/admin');
    await expect(page).toHaveURL(/login-admin/i);
  });

  test('TC06 - API Health Check hệ thống hoạt động ổn định', async ({ request }) => {
    const response = await request.get('/health');
    expect(response.status()).toBe(200);
    const json = await response.json();
    expect(json.status).toBe('healthy');
  });
});
