<?php
// Determine current script name for active class
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <span class="gold">JP</span><span> PROPERTIES</span>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo $current == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        </li>
        <li><a href="plots.php"><i class="fas fa-map-marker-alt"></i> <span>Plot Management</span></a></li>
        </li>
        <li class="<?php echo $current == 'gallery.php' ? 'active' : ''; ?>">
            <a href="gallery.php"><i class="fas fa-images"></i> <span>Gallery Management</span></a>
        </li>
        <li><a href="dashboard.php#leads-section"><i class="fas fa-users"></i> <span>Leads Management</span></a></li>

        <li><a href="#"><i class="fas fa-user-circle"></i> <span>Admin Profile</span></a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>