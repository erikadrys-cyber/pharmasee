<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="plugins/admin_sidebar.css?v=4">

<div class="sidebar close">
  <div class="logo-details">
    <img src="website_icon/websidebar.png" alt="PharmaSee Logo">
    <span class="logo_name">Menu</span>
  </div>

  <ul class="nav-links">
    <li>
      <a href="dashboard.php">
        <i class='bx bx-grid-alt'></i>
        <span class="link_name">Dashboard</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="dashboard.php">Dashboard</a></li>
      </ul>
    </li>

    <li>
      <a href="manage_branches.php">
        <i class='bx bx-buildings'></i>
        <span class="link_name">Manage Branches</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="manage_branches.php">Manage Branches</a></li>
      </ul>
    </li>

    <li>
      <a href="admin_notifications.php">
        <i class='bx bx-bell'></i>
        <span class="link_name">Notifications</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="admin_notifications.php">Notifications</a></li>
      </ul>
    </li>

    <li>
      <a href="admin_messages.php">
        <i class='bx bx-message-dots'></i>
        <span class="link_name">Messages</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="admin_messages.php">Messages</a></li>
      </ul>
    </li>

    <li>
      <div class="profile-details">
        <div class="profile-content">
          <img src="img/admin.png" alt="profileImg">
        </div>
        <div class="name-job">
          <div class="profile_name">PharmaSee</div>
          <div class="job">Administrator</div>
        </div>
        <a href="login.php"><i class='bx bx-log-out'></i></a>
      </div>
    </li>
  </ul>
</div>