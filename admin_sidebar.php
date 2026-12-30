<?php
// Shared admin sidebar — include at top of every admin page
// $activePage: 'dashboard' | 'search' | 'participants' | 'edit' | 'delete' | 'interest'
$activePage = $activePage ?? '';
$adminUser  = htmlspecialchars($_SESSION['username'] ?? 'Admin');

function sidebarLink($href, $icon, $label, $page, $active, $danger=false) {
    $cls = ($active === $page) ? 'active' : '';
    if ($danger) $cls .= ' danger-link';
    echo "<li><a href=\"$href\" class=\"$cls\"><i class=\"fa-solid $icon\"></i> $label</a></li>";
}
?>
<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="admin-sidebar" id="adminSidebar">
    <a href="admin_menu.php" class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="fa-solid fa-bicycle"></i></div>
        <div class="sidebar-logo-text">
            Cit-E Cycling
            <span>Admin Panel</span>
        </div>
    </a>

    <div class="sidebar-section-label">Main</div>
    <ul class="sidebar-nav">
        <?php sidebarLink('admin_menu.php','fa-gauge-high','Dashboard','dashboard',$activePage); ?>
    </ul>

    <div class="sidebar-section-label">Participants</div>
    <ul class="sidebar-nav">
        <?php sidebarLink('search_form.php','fa-magnifying-glass','Search','search',$activePage); ?>
        <?php sidebarLink('view_participants_edit_delete.php','fa-users','All Participants','participants',$activePage); ?>
        <?php sidebarLink('view_edit_participant.php','fa-pen-to-square','Edit Scores','edit',$activePage); ?>
        <?php sidebarLink('view_delete_participant.php','fa-trash-can','Delete Riders','delete',$activePage,true); ?>
    </ul>

    <div class="sidebar-section-label">Data</div>
    <ul class="sidebar-nav">
        <?php sidebarLink('admin_menu.php#interest','fa-envelope-open-text','Interest Registrations','interest',$activePage); ?>
    </ul>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><i class="fa-solid fa-user"></i></div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= $adminUser ?></div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> Sign out
        </a>
    </div>
</aside>
