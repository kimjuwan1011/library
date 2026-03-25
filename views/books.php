<section class="card">
    <h2>자료실</h2>
    <div class="library-table-wrap">
        <table class="library-table books-table">
            <thead>
                <tr>
                    <th>도서사진</th>
                    <th>도서명</th>
                    <th>저자명</th>
                    <th>발행년</th>
                    <th>가격</th>
                    <th>대출가능상태</th>
                    <th>대출기간</th>
                    <th>대출 가능한 도서수</th>
                    <th>처리</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book) { ?>
                <?php
                $imagePath = !empty($book['image_path']) ? $book['image_path'] : 'assets/images/books/books1.jpg';
                $isAvailable = (int)$book['available_quantity'] > 0;
                ?>
                <tr>
                    <td><img src="<?php echo e($imagePath); ?>" alt="<?php echo e($book['title']); ?>" class="table-book-image"></td>
                    <td><?php echo e($book['title']); ?></td>
                    <td><?php echo e($book['author']); ?></td>
                    <td><?php echo e($book['publish_year']); ?></td>
                    <td><?php echo number_format((int)$book['price']); ?>원</td>
                    <td>
                        <?php if ($isAvailable) { ?>
                            <span class="status-badge available">대출 가능</span>
                        <?php } else { ?>
                            <span class="status-badge reserved">대출 중</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($isAvailable) { ?>
                            대출일 포함 10일
                        <?php } elseif (!empty($book['next_due_date'])) { ?>
                            반납예정 <?php echo e(date('Y-m-d', strtotime($book['next_due_date']))); ?>
                        <?php } else { ?>
                            대출 중
                        <?php } ?>
                    </td>
                    <td><?php echo number_format((int)$book['available_quantity']); ?>권</td>
                    <td>
                        <?php if (!$isAvailable) { ?>
                            대출 불가
                        <?php } elseif (!is_logged_in()) { ?>
                            로그인 필요
                        <?php } else { ?>
                            <form method="post" action="<?php echo e(page_url('books', 'rent')); ?>">
                                <input type="hidden" name="book_no" value="<?php echo e($book['book_no']); ?>">
                                <button type="submit">대출</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
