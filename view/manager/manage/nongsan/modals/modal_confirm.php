<div id="modal-global-confirm" class="overlay-css">
    <div class="popup" style="max-width: 450px;">
        <div class="popup-header">
            <h3 style="color: #dc3545; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-exclamation-triangle"></i> Xác nhận hành động
            </h3>
            <span class="close" onclick="closeGlobalConfirm()">&times;</span>
        </div>
        <div class="popup-content">
            <p id="global-confirm-msg" style="font-size: 1rem; color: #555; white-space: pre-line; line-height: 1.5;"></p>
            
            <div class="form-actions-btn">
                <button type="button" class="btn-cancel" onclick="closeGlobalConfirm()">Hủy bỏ</button>
                <button type="button" class="btn-delete-confirm" onclick="submitGlobalForm()">Đồng ý</button>
            </div>
        </div>
    </div>
</div>
