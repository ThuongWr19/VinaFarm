
<div id="modal-global-detail" class="overlay-css">
    <div class="popup" style="max-width: 600px;">
        <div class="popup-header">
            <h3 id="detail-title" style="color: var(--main); border-bottom: 2px solid var(--main); padding-bottom: 10px;">Chi tiết</h3>
            <span class="close" onclick="closeDetailModal()">&times;</span>
        </div>
        <div class="popup-content">
            <table class="detail-table" id="detail-table-body" style="width: 100%; border-collapse: collapse;">
                </table>
            
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn-cancel" onclick="closeDetailModal()">Đóng</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<script>
    // Hàm mở Modal và hiển thị dữ liệu
    function showDetail(title, dataObj) {
        // 1. Set tiêu đề
        document.getElementById('detail-title').innerText = title;

        // 2. Tạo nội dung bảng
        let html = '';
        for (const [label, value] of Object.entries(dataObj)) {
            // Kiểm tra nếu value là null hoặc undefined thì để trống
            let displayValue = (value === null || value === undefined) ? '' : value;
            html += `<tr>
                        <th>${label}</th>
                        <td>${displayValue}</td>
                     </tr>`;
        }
        document.getElementById('detail-table-body').innerHTML = html;

        // 3. Hiển thị modal
        document.getElementById('modal-global-detail').classList.add('show');
    }

    function closeDetailModal() {
        document.getElementById('modal-global-detail').classList.remove('show');
    }
function globalSearch(inputElement) {

    

    const filter = inputElement.value.toUpperCase();
    
    // 1. Tìm trong các BẢNG (Table)
    // Loại bỏ kiểm tra offsetParent để tìm kiếm được cả trong các tab đang ẩn (giữ đồng bộ khi chuyển tab)
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        const rows = table.getElementsByTagName("tr");
        for (let i = 0; i < rows.length; i++) {
            // Bỏ qua dòng tiêu đề
            if (rows[i].parentNode.tagName === 'THEAD' || rows[i].getElementsByTagName('th').length > 0) {
                continue;
            }
            
            const txtValue = rows[i].textContent || rows[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });

    // 2. Tìm trong các THẺ (Card) - ĐÃ SỬA LỖI
    // Tìm tất cả card kể cả những cái đang bị ẩn do lần tìm kiếm trước
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        const txtValue = card.textContent || card.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
            // Nếu khớp từ khóa -> Hiển thị lại (xóa style display:none inline)
            card.style.display = "";
        } else {
            // Nếu không khớp -> Ẩn đi
            card.style.display = "none";
        }
    });
}
</script>