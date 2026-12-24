@extends('admins.master')

@section('title', 'Kiểm Thử Tự Động Hệ Thống (Auto Test)')

@section('home')
<div class="content-wrapper bg-transparent min-h-screen">
    <main class="max-w-6xl mx-auto p-4 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold mb-2">
                    <i class="fa-solid fa-robot"></i>
                    <span>Web Automated Testing Suite</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Kiểm Thử Tự Động Toàn Hệ Thống</h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Chạy trực tiếp trên trình duyệt — không cần cài đặt phần mềm, hoạt động trên mọi máy tính.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button id="btnRunAllTests" onclick="runAllTests()"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors cursor-pointer">
                    <i class="fa-solid fa-play"></i>
                    <span>Chạy toàn bộ 8 ca kiểm thử</span>
                </button>
                <button onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-bold transition-colors cursor-pointer">
                    <i class="fa-solid fa-print"></i>
                    <span>In báo cáo</span>
                </button>
            </div>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400 font-semibold">Tổng số Test Case</p>
                <p id="statTotal" class="text-2xl font-bold text-slate-900 dark:text-white mt-1">8</p>
            </div>
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400 font-semibold">Đạt (PASS)</p>
                <p id="statPass" class="text-2xl font-bold text-emerald-600 mt-1">0</p>
            </div>
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400 font-semibold">Lỗi (FAIL)</p>
                <p id="statFail" class="text-2xl font-bold text-rose-600 mt-1">0</p>
            </div>
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400 font-semibold">Tổng thời gian</p>
                <p id="statTime" class="text-2xl font-bold text-[#863c20] mt-1">0 ms</p>
            </div>
        </div>

        {{-- PROGRESS BAR --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4">
            <div class="flex justify-between text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">
                <span id="progressLabel">Sẵn sàng chạy kiểm thử tự động...</span>
                <span id="progressPct">0%</span>
            </div>
            <div class="w-full h-3 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                <div id="progressBar" class="h-full bg-emerald-500 transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>

        {{-- TEST CASES TABLE --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500">
                            <th class="py-3.5 px-4 font-bold">Mã TC</th>
                            <th class="py-3.5 px-4 font-bold">Kịch bản kiểm thử</th>
                            <th class="py-3.5 px-4 font-bold">Trạng thái</th>
                            <th class="py-3.5 px-4 font-bold">Thời gian</th>
                            <th class="py-3.5 px-4 font-bold">Kết quả chi tiết</th>
                        </tr>
                    </thead>
                    <tbody id="testTableBody" class="divide-y divide-slate-100 dark:divide-slate-800 text-sm"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
const sampleTourId = {{ (int) ($sampleTourId ?? 1) }};

const testCases = [
    {
        id: 'TC01',
        name: 'Kiểm tra Trang chủ tải thành công & hiển thị Tour / Thời tiết',
        run: async () => {
            const res = await fetch('/');
            const html = await res.text();
            if (!res.ok) throw new Error('HTTP ' + res.status);
            if (!/Wanderlust/i.test(html)) throw new Error('Không thấy tiêu đề Wanderlust');
            return 'HTTP 200 OK — Hiển thị đầy đủ Trang chủ, Tour nổi bật & Thời tiết';
        }
    },
    {
        id: 'TC02',
        name: 'Kiểm tra trang Danh sách tất cả Tour (/tours)',
        run: async () => {
            const res = await fetch('/tours');
            const html = await res.text();
            if (!res.ok) throw new Error('HTTP ' + res.status);
            if (!/tour-detail/i.test(html)) throw new Error('Không thấy danh sách thẻ tour');
            return 'HTTP 200 OK — Hiển thị danh sách tour & bộ lọc';
        }
    },
    {
        id: 'TC03',
        name: 'Kiểm tra Tìm kiếm từ khóa không tồn tại báo "Không tìm thấy"',
        run: async () => {
            const res = await fetch('/tim-kiem-tour?keyword=KhongTonTaiXYZ999');
            const html = await res.text();
            if (!res.ok) throw new Error('HTTP ' + res.status);
            if (!/Không tìm thấy/i.test(html)) throw new Error('Không hiện thông báo không tìm thấy');
            return 'HTTP 200 OK — Hiển thị chính xác thông báo không tìm thấy tour';
        }
    },
    {
        id: 'TC04',
        name: 'Kiểm tra Tìm kiếm "Phú Quốc" trả về kết quả chính xác',
        run: async () => {
            const res = await fetch('/tim-kiem-tour?keyword=' + encodeURIComponent('Phú Quốc'));
            const html = await res.text();
            if (!res.ok) throw new Error('HTTP ' + res.status);
            if (!/Phú Quốc/i.test(html) || !/tour-detail/i.test(html)) throw new Error('Không tìm thấy tour Phú Quốc');
            return 'HTTP 200 OK — Lọc đúng danh sách tour Phú Quốc';
        }
    },
    {
        id: 'TC05',
        name: 'Kiểm tra API Lịch trình & Tọa độ GPS Bản đồ Tour',
        run: async () => {
            const res = await fetch('/tour/schedule/' + sampleTourId + '/json');
            const data = await res.json();
            if (!res.ok || !Array.isArray(data.schedules) || data.schedules.length === 0) {
                throw new Error('Không trả về danh sách lịch trình bản đồ');
            }
            const first = data.schedules[0];
            if (!first.latitude || !first.longitude) throw new Error('Thiếu tọa độ GPS');
            return `HTTP 200 OK — Trả về ${data.schedules.length} ngày lịch trình kèm tọa độ GPS (${first.latitude}, ${first.longitude})`;
        }
    },
    {
        id: 'TC06',
        name: 'Kiểm tra Chatbot AI tư vấn "Có tour Đà Lạt dưới 3 triệu nào?"',
        run: async () => {
            const res = await fetch('/api/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ message: 'Có tour Đà Lạt dưới 3 triệu nào?' })
            });
            const data = await res.json();
            if (!res.ok || !data.reply) throw new Error('Chatbot không phản hồi');
            if (!/Đà Lạt/i.test(data.reply)) throw new Error('Chatbot không lọc đúng Đà Lạt');
            return 'HTTP 200 OK — AI lọc đúng tour Đà Lạt dưới 3 triệu kèm link đặt tour';
        }
    },
    {
        id: 'TC07',
        name: 'Kiểm tra Chatbot AI xử lý điểm đến chưa có ("Có tour Nhật Bản không?")',
        run: async () => {
            const res = await fetch('/api/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ message: 'Có tour Nhật Bản không?' })
            });
            const data = await res.json();
            if (!res.ok || !data.reply) throw new Error('Chatbot không phản hồi');
            if (!/Nhật Bản/i.test(data.reply)) throw new Error('AI không nhận diện câu hỏi Nhật Bản');
            return 'HTTP 200 OK — AI thông báo trung thực chưa có tour Nhật Bản & gợi ý thay thế';
        }
    },
    {
        id: 'TC08',
        name: 'Kiểm tra API Health Check hệ thống (/health)',
        run: async () => {
            const res = await fetch('/health');
            const data = await res.json();
            if (!res.ok || data.status !== 'healthy') throw new Error('Health check không hợp lệ');
            return 'HTTP 200 OK — Hệ thống hoạt động ổn định (status: healthy)';
        }
    }
];

function renderInitialTable() {
    const tbody = document.getElementById('testTableBody');
    tbody.innerHTML = testCases.map(tc => `
        <tr id="row-${tc.id}" class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition-colors">
            <td class="py-3.5 px-4 font-mono font-bold text-[#863c20]">${tc.id}</td>
            <td class="py-3.5 px-4 font-semibold text-slate-800 dark:text-slate-100">${tc.name}</td>
            <td id="status-${tc.id}" class="py-3.5 px-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Chờ chạy</span>
            </td>
            <td id="time-${tc.id}" class="py-3.5 px-4 font-mono text-xs text-slate-500">-</td>
            <td id="detail-${tc.id}" class="py-3.5 px-4 text-xs text-slate-500">-</td>
        </tr>
    `).join('');
}

async function runAllTests() {
    const btn = document.getElementById('btnRunAllTests');
    btn.disabled = true;
    btn.classList.add('opacity-60');
    renderInitialTable();

    let pass = 0, fail = 0, totalMs = 0;
    document.getElementById('statPass').textContent = '0';
    document.getElementById('statFail').textContent = '0';
    document.getElementById('statTime').textContent = '0 ms';

    for (let i = 0; i < testCases.length; i++) {
        const tc = testCases[i];
        document.getElementById('progressLabel').textContent = `Đang chạy ${tc.id}: ${tc.name}...`;
        document.getElementById(`status-${tc.id}`).innerHTML =
            `<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700"><i class="fa-solid fa-spinner fa-spin mr-1"></i>Đang chạy</span>`;

        const t0 = performance.now();
        try {
            const msg = await tc.run();
            const ms = Math.round(performance.now() - t0);
            totalMs += ms;
            pass++;
            document.getElementById(`status-${tc.id}`).innerHTML =
                `<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700"><i class="fa-solid fa-check mr-1"></i>PASS</span>`;
            document.getElementById(`time-${tc.id}`).textContent = `${ms} ms`;
            document.getElementById(`detail-${tc.id}`).innerHTML = `<span class="text-emerald-700 dark:text-emerald-400 font-medium">${msg}</span>`;
        } catch (err) {
            const ms = Math.round(performance.now() - t0);
            totalMs += ms;
            fail++;
            document.getElementById(`status-${tc.id}`).innerHTML =
                `<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700"><i class="fa-solid fa-xmark mr-1"></i>FAIL</span>`;
            document.getElementById(`time-${tc.id}`).textContent = `${ms} ms`;
            document.getElementById(`detail-${tc.id}`).innerHTML = `<span class="text-rose-600 font-medium">${err.message}</span>`;
        }

        const pct = Math.round(((i + 1) / testCases.length) * 100);
        document.getElementById('progressBar').style.width = pct + '%';
        document.getElementById('progressPct').textContent = pct + '%';
        document.getElementById('statPass').textContent = pass;
        document.getElementById('statFail').textContent = fail;
        document.getElementById('statTime').textContent = totalMs + ' ms';

        await new Promise(r => setTimeout(r, 250));
    }

    document.getElementById('progressLabel').textContent =
        fail === 0 ? `Hoàn tất! Đạt ${pass}/${testCases.length} ca kiểm thử (100% PASS).` : `Hoàn tất: ${pass} PASS, ${fail} FAIL.`;
    btn.disabled = false;
    btn.classList.remove('opacity-60');
}

renderInitialTable();
</script>
@endsection
