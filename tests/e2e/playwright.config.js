const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
  testDir: '.',
  timeout: 45000,
  retries: 0,
  reporter: [['list'], ['html', { open: 'always', outputFolder: 'playwright-report' }]],
  use: {
    baseURL: process.env.BASE_URL || 'https://wandervibe.me',
    viewport: { width: 1366, height: 768 },
    screenshot: 'on',
    video: 'off',
    launchOptions: {
      slowMo: 500, // Chạy chậm vừa phải để hội đồng quan sát rõ từng thao tác
    },
  },
});
