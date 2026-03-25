<?php
$isEdit = !empty($editingPopup);
$popupFormAction = $isEdit ? page_url('admin_popups', 'update', array(), true) : page_url('admin_popups', 'create', array(), true);
?>
<section class="grid two">
    <div class="card">
        <h2><?php echo $isEdit ? '팝업 수정' : '팝업 등록'; ?></h2>
        <form method="post" enctype="multipart/form-data" action="<?php echo e($popupFormAction); ?>" class="form-grid">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="popup_no" value="<?php echo e($editingPopup['popup_no']); ?>">
            <?php } ?>
            <label>제목<input type="text" name="title" value="<?php echo $isEdit ? e($editingPopup['title']) : ''; ?>" required></label>
            <label>내용<textarea name="content" required><?php echo $isEdit ? e($editingPopup['content']) : ''; ?></textarea></label>
            <label>시작일<input type="date" name="start_date" value="<?php echo $isEdit ? e($editingPopup['start_date']) : ''; ?>" required></label>
            <label>종료일<input type="date" name="end_date" value="<?php echo $isEdit ? e($editingPopup['end_date']) : ''; ?>" required></label>
            <label>팝업 이미지<input type="file" name="image_file" accept=".jpg,.jpeg,.png"></label>
            <label class="checkbox-inline"><input type="checkbox" name="is_active" value="1" <?php echo !$isEdit || (int)$editingPopup['is_active'] === 1 ? 'checked' : ''; ?>>활성화</label>
            <button type="submit"><?php echo $isEdit ? '수정' : '등록'; ?></button>
        </form>
    </div>

    <div class="card">
        <h2>팝업 목록</h2>
        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>제목</th>
                        <th>기간</th>
                        <th>상태</th>
                        <th>수정</th>
                        <th>삭제</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($popups as $popup) { ?>
                    <tr>
                        <td><?php echo e($popup['title']); ?></td>
                        <td><?php echo e($popup['start_date']); ?> ~ <?php echo e($popup['end_date']); ?></td>
                        <td><?php echo (int)$popup['is_active'] === 1 ? '활성화' : '중지'; ?></td>
                        <td><a href="<?php echo e(page_url('admin_popups', '', array('popup_no' => $popup['popup_no']), true)); ?>" class="btn-inline-link">수정</a></td>
                        <td>
                            <form method="post" action="<?php echo e(page_url('admin_popups', 'delete', array(), true)); ?>" onsubmit="return confirm('삭제하시겠습니까?');">
                                <input type="hidden" name="popup_no" value="<?php echo e($popup['popup_no']); ?>">
                                <button type="submit">삭제</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (empty($popups)) { ?>
                    <tr><td colspan="5" class="empty-state">등록된 팝업이 없습니다.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
