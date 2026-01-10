<?php
// Dữ liệu cho Dropdown chọn khi giao việc
$listKhuDat = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID); 
$listMuaVu = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);
?>

<div id="modal-tasks" class="overlay-css">
    <div class="popup" style="max-width: 800px; width:95%;">
        <div class="popup-header"><h3>Phân công: <span id="task_user_name"></span></h3><span class="close" onclick="closeModal('modal-tasks')">&times;</span></div>
        <div class="popup-content">
            <div style="max-height: 250px; overflow-y: auto;">
                <table style="width: 100%; font-size: 0.9rem;" class="farm-table">
                    <thead><tr><th>Loại</th><th>Đối tượng</th><th>Nhiệm vụ</th><th>Ngày</th><th>Xóa</th></tr></thead>
                    <tbody id="task_table_body"></tbody>
                </table>
            </div>
            <div style="background:#f5f7fa; padding:15px; margin-top:15px; border-radius:5px;">
                <h4 style="margin-top:0"><i class="fa-solid fa-plus-circle"></i> Giao việc mới</h4>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_task">
                    <input type="hidden" name="nhan_vien_id" id="nhan_vien_id_assign">
                    <input type="hidden" name="doi_tuong_id" id="doi_tuong_id_input">
                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <select id="taskTypeSelect" onchange="toggleTaskInputs()" required style="width:100%; padding:8px;">
                                <option value="">-- Loại --</option><option value="khudat">Khu đất</option><option value="muavu">Mùa vụ</option>
                            </select>
                        </div>
                        <div style="flex:1; display:none;" id="divKhuDat">
                            <select id="selectKhuDat" onchange="updateDoiTuongId(this)" style="width:100%; padding:8px;">
                                <option value="">-- Chọn Khu đất --</option>
                                <?php foreach($listKhuDat as $kd): ?><option value="<?= $kd->IDKhudat ?>"><?= $kd->tenkhudat ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div style="flex:1; display:none;" id="divMuaVu">
                            <select id="selectMuaVu" onchange="updateDoiTuongId(this)" style="width:100%; padding:8px;">
                                <option value="">-- Chọn Mùa vụ --</option>
                                <?php foreach($listMuaVu as $mv): ?><option value="<?= $mv->IDMuavu ?>"><?= $mv->tenmuavu ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <textarea name="nhiem_vu" rows="2" required placeholder="Nội dung công việc..." style="width:100%; margin-top:10px;"></textarea>
                    <button type="submit" class="btn-submit" style="width:100%; margin-top:10px;">Lưu phân công</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal-transfer" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3 style="color:#e67e22;">Bàn Giao Công Việc</h3><span class="close" onclick="closeModal('modal-transfer')">&times;</span></div>
        <div class="popup-content">
            <div style="background:#fff3cd; color:#856404; padding:10px; margin-bottom:15px;">Nhân viên này đang phụ trách Mùa vụ. Chọn người thay thế trước khi xóa.</div>
            <form method="POST">
                <input type="hidden" name="action" value="transfer_and_delete">
                <input type="hidden" name="id_old" id="transfer-id-old">
                <label>Người nhận bàn giao:</label>
                <select name="id_new" required style="width:100%; padding:8px;">
                    <option value="">-- Chọn nhân viên --</option>
                    <?php foreach ($listNhanVien as $staff): ?>
                        <option value="<?= $staff['IDNguoidung'] ?>"><?= $staff['hoten'] ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-actions-btn" style="margin-top:15px;"><button type="submit" class="btn-submit">Xác nhận & Xóa</button></div>
            </form>
        </div>
    </div>
</div>

<form id="deleteTaskForm" method="POST" style="display:none;">
    <input type="hidden" name="action" value="delete_task">
    <input type="hidden" name="task_id" id="del_task_id">
</form>

<script>
    function showTasks(userId, userName) {
        document.getElementById('task_user_name').innerText = userName; 
        document.getElementById('nhan_vien_id_assign').value = userId;
        const tbody = document.getElementById('task_table_body');
        tbody.innerHTML = '';
        const tasks = tasksData[userId] || [];
        
        if (tasks.length === 0) tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:10px;">Chưa có nhiệm vụ.</td></tr>';
        else {
            tasks.forEach(t => {
                let badge = t.IDKhudat ? 'Đất' : 'Vụ';
                let target = t.tenkhudat || t.tenmuavu || '---';
                tbody.innerHTML += `<tr><td>${badge}</td><td><b>${target}</b></td><td>${t.NhiemVu}</td><td>${t.NgayPhanCong}</td>
                    <td><button type="button" onclick="deleteTask(${t.IDPhanCong})" class="button btn-delete"><i class="fa-solid fa-trash"></i></button></td></tr>`;
            });
        }
        openModal('modal-tasks');
    }

    function deleteTask(id) {
        if(confirm('Xóa nhiệm vụ này?')) {
            document.getElementById('del_task_id').value = id;
            document.getElementById('deleteTaskForm').submit();
        }
    }

    function toggleTaskInputs() {
        const type = document.getElementById('taskTypeSelect').value;
        document.getElementById('divKhuDat').style.display = (type === 'khudat') ? 'block' : 'none';
        document.getElementById('divMuaVu').style.display = (type === 'muavu') ? 'block' : 'none';
        document.getElementById('doi_tuong_id_input').value = '';
    }

    function updateDoiTuongId(select) { document.getElementById('doi_tuong_id_input').value = select.value; }

    function openTransferModal(oldId) {
        document.getElementById('transfer-id-old').value = oldId;
        const select = document.querySelector('select[name="id_new"]');
        for (let i = 0; i < select.options.length; i++) {
            select.options[i].disabled = (select.options[i].value == oldId);
        }
        openModal('modal-transfer');
    }
</script>