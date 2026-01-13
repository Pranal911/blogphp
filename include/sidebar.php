<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-lg-3">
    <ul class="list-group">
        <a href="dashboard.php" class="list-group-item list-group-item-action <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>
        <a href="category-list.php" class="list-group-item list-group-item-action <?= in_array($current_page, ['category-list.php', 'category-create.php', 'category-edit.php']) ? 'active' : '' ?>">
            Categories
        </a>
        <a href="post-list.php" class="list-group-item list-group-item-action <?= in_array($current_page, ['post-list.php', 'post-create.php', 'post-edit.php']) ? 'active' : '' ?>">
            Posts
        </a>
        <a href="comment-list.php" class="list-group-item list-group-item-action <?= $current_page == 'comment-list.php' ? 'active' : '' ?>">
            Comments
        </a>
        <a href="user-list.php" class="list-group-item list-group-item-action <?= $current_page == 'user-list.php' ? 'active' : '' ?>">
            Users
        </a>
    </ul>
</div>