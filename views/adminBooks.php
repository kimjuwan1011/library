<section class="grid two">
    <div class="card">
        <h2>신규도서등록</h2>
        <form method="post" enctype="multipart/form-data" action="<?php echo e(page_url('admin_books', 'create', array(), true)); ?>" class="form-grid">
            <label>도서명<input type="text" name="title" required></label>
            <label>저자명<input type="text" name="author" required></label>
            <label>출판사<input type="text" name="publisher" required></label>
            <label>발행년<input type="number" name="publish_year" min="1900" max="2100" required></label>
            <label>가격<input type="number" name="price" min="0" required></label>
            <label>수량<input type="number" name="quantity" min="1" required></label>
            <label>카테고리<input type="text" name="category" value="도서"></label>
            <label>도서사진<input type="file" name="image_file" accept=".jpg,.jpeg,.png" required></label>
            <label>설명<textarea name="description"></textarea></label>
            <button type="submit">등록</button>
        </form>
    </div>

    <div class="card">
        <h2>등록 도서 목록</h2>
        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>사진</th>
                        <th>도서명</th>
                        <th>저자명</th>
                        <th>출판사</th>
                        <th>발행년</th>
                        <th>가격</th>
                        <th>재고</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book) { ?>
                    <?php $imagePath = !empty($book['image_path']) ? $book['image_path'] : 'assets/images/books/books1.jpg'; ?>
                    <tr>
                        <td><img src="<?php echo e($imagePath); ?>" alt="<?php echo e($book['title']); ?>" class="table-book-image"></td>
                        <td><?php echo e($book['title']); ?></td>
                        <td><?php echo e($book['author']); ?></td>
                        <td><?php echo e($book['publisher']); ?></td>
                        <td><?php echo e($book['publish_year']); ?></td>
                        <td><?php echo number_format((int)$book['price']); ?>원</td>
                        <td><?php echo e($book['available_quantity']); ?>/<?php echo e($book['quantity']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
