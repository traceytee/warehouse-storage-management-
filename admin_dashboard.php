<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>
    <meta charset="UTF-8">
    <title>Dashboard - Warehouse System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
        }

        .sidebar {
            width: 220px;
            background: #2f3542;
            color: #fff;
            min-height: 100vh;
            padding: 20px 15px;
            position: fixed;
            overflow-y: auto;
        }

        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 30px;
            text-align: center;
            color: #00adb5;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #dcdde1;
            text-decoration: none;
            padding: 12px 10px;
            border-radius: 6px;
            transition: background 0.2s;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: #57606f;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a.active {
            background: #00adb5;
        }

        .main {
            margin-left: 220px;
            padding: 30px;
            flex: 1;
        }

        .header {
            background: linear-gradient(90deg, #00adb5, #00adb5);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-bottom: 4px solid #0056b3;
        }

        .header h1 {
            font-size: 22px;
            color: #fff;
        }

        .logout {
            background: #e84118;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .logout:hover {
            background: #c23616;
        }

        .widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            text-align: center;
        }

        .card i {
            font-size: 30px;
            margin-bottom: 10px;
            color: #00adb5;
        }

        .card h3 {
            font-size: 22px;
            margin: 10px 0 5px;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        .storage-unit-badge {
            background: #00adb5;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 14px;
            position: absolute;
            top: 10px;
            right: 10px;
        }
.footer {
  background-color: #1e1e1e;
  color: #fff;
  text-align: center;
  padding: 3rem 1rem; /* Increased from 1.5rem to 3rem */
}

.footer-container {
  max-width: 1200px;
  margin: auto;
}

.social-icons a {
  color: #fff;
  margin: 0 15px;
  font-size: 1.8rem; /* Slightly bigger icons */
  transition: color 0.3s ease;
}
.elementor-icon svg {
    width: 180px;
    height: 180px;
}

.social-icons a:hover {
  color: #00bcd4;
}
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 250px; /* or whatever your sidebar width is */
  height: 100vh; /* full viewport height */
  overflow-y: auto; /* enables vertical scroll */
  background-color: #2c3e50;
  padding: 1rem;
  box-sizing: border-box;
}


    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TEE WMS</h2>
        <a href="admin_dashboard.php" class="<?php echo $activePage == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="inventory.php" class="<?php echo $activePage == 'inventory' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> Inventory</a>
        <a href="incominggoods.php" class="<?php echo $activePage == 'incominggoods' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Incoming Goods</a>
        <a href="outgoinggoods.php" class="<?php echo $activePage == 'outgoinggoods' ? 'active' : ''; ?>"><i class="fas fa-box-open"></i> Outgoing Goods</a>
        <a href="supplier.php" class="<?php echo $activePage == 'supplier' ? 'active' : ''; ?>"><i class="fas fa-user-tag"></i> Suppliers</a>
        <a href="customer.php" class="<?php echo $activePage == 'customer' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="storage_units.php" class="<?php echo $activePage == 'storage_units' ? 'active' : ''; ?>">
            <i class="fas fa-warehouse"></i> Storage Units 
                 <a href="systeminformation.php" class="<?php echo $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Information</a>
  
        </a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome,you're logged in <?php echo htmlspecialchars($_SESSION['user']); ?> 👋</h1>
            <form method="post" action="logout.php" style="margin: 0;">
                <button class="logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Your dashboard content goes here -->
        <div class="widgets">
            <div class="card">
            <div class="et_pb_row et_pb_row_3 et_pb_equal_columns et_pb_gutters2 et_pb_row_4col">
				<div class="et_pb_column et_pb_column_1_4 et_pb_column_3  et_pb_css_mix_blend_mode_passthrough">
		<div class="et_pb_module et_pb_image et_pb_image_0">
	<span class="et_pb_image_wrap "><img decoding="async" src="https://img.freepik.com/premium-psd/blue-graph-with-line-graph-arrow-pointing-up_908104-23.jpgz" alt="" title=""></span>
			</div><div class="et_pb_module et_pb_text et_pb_text_4  et_pb_text_align_left et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><h4><strong> Storage System</strong></h4></div>
			</div><div class="et_pb_module et_pb_text et_pb_text_5  et_pb_text_align_center et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><p><span>The innovative layout<br></span></p>
<p><span></span></p></div>
			</div><div class="et_pb_button_module_wrapper et_pb_button_2_wrapper et_pb_button_alignment_center et_pb_module  dbdb-icon-on-right dbdb-icon-on-hover dbdb-has-custom-padding">
				<a class="et_pb_button et_pb_button_2 et_pb_bg_layout_light" href="https://www.zikooint.com/solution/r-bot-h-bot-six-way-shuttle-dense-storage-system"></a>
			</div>
			</div><div class="et_pb_column et_pb_column_1_4 et_pb_column_4  et_pb_css_mix_blend_mode_passthrough">
		<div class="et_pb_module et_pb_image et_pb_image_1">
	<span class="et_pb_image_wrap "><img decoding="async" src="https://www.zikooint.com/wp-content/uploads/2025/03/存储拣选-封面.webp" alt="" title=""></span>
			</div><div class="et_pb_module et_pb_text et_pb_text_6  et_pb_text_align_left et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><h4><strong> Storage &amp; System</strong></h4></div>
			</div><div class="et_pb_module et_pb_text et_pb_text_7  et_pb_text_align_center et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><p><span>Through the flexible deployment of vertical two-way …<br></span></p>
<p><span></span></p></div>
			</div><div class="et_pb_button_module_wrapper et_pb_button_3_wrapper et_pb_button_alignment_center et_pb_module  dbdb-icon-on-right dbdb-icon-on-hover dbdb-has-custom-padding">
				<a class="et_pb_button et_pb_button_3 et_pb_bg_layout_light" href="https://www.zikooint.com/solution/r-bot-h-bot-six-way-shuttle-storage-picking-system"></a>
			</div>
			</div><div class="et_pb_column et_pb_column_1_4 et_pb_column_5  et_pb_css_mix_blend_mode_passthrough">
		<div class="et_pb_module et_pb_image et_pb_image_2">
		<span class="et_pb_image_wrap "><img decoding="async" src="https://www.zikooint.com/wp-content/uploads/2025/03/窄巷道存储系统.jpg" alt="" title=""></span>
			</div><div class="et_pb_module et_pb_text et_pb_text_8  et_pb_text_align_left et_pb_bg_layout_light">
			<div class="et_pb_text_inner"><h4><strong>Narrow aisle storage system</strong></h4></div>
			</div><div class="et_pb_module et_pb_text et_pb_text_9  et_pb_text_align_center et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><p><span>The Storage System…</span></p>
<p><span></span></p></div>
			</div><div class="et_pb_button_module_wrapper et_pb_button_4_wrapper et_pb_button_alignment_center et_pb_module  dbdb-icon-on-right dbdb-icon-on-hover dbdb-has-custom-padding">
				<a class="et_pb_button et_pb_button_4 et_pb_bg_layout_light" href="https://www.zikooint.com/solution-narrow-aisle-storage-system"></a>
			</div>
			</div><div class="et_pb_column et_pb_column_1_4 et_pb_column_6  et_pb_css_mix_blend_mode_passthrough et-last-child">
		<div class="et_pb_module et_pb_image et_pb_image_3">
		<span class="et_pb_image_wrap "><img decoding="async" src="https://www.zikooint.com/wp-content/uploads/2025/03/窄巷道拣选系统.jpg" alt="" title=""></span>
			</div><div class="et_pb_module et_pb_text et_pb_text_10  et_pb_text_align_left et_pb_bg_layout_light">
		<div class="et_pb_text_inner"><h4><strong>Narrow aisle picking system</strong></h4></div>
			</div><div class="et_pb_module et_pb_text et_pb_text_11  et_pb_text_align_center et_pb_bg_layout_light">
			<div class="et_pb_text_inner"><p><span>The narrow aisle storage system …</span></p>
<p><span></span></p></div>
			</div><div class="et_pb_button_module_wrapper et_pb_button_5_wrapper et_pb_button_alignment_center et_pb_module  dbdb-icon-on-right dbdb-icon-on-hover dbdb-has-custom-padding">
				<a class="et_pb_button et_pb_button_5 et_pb_bg_layout_light" href="https://www.zikooint.com/u-bot-amr-narrow-aisle-picking-system"></a>
			</div>
			</div>
			<section class="elementor-section elementor-inner-section elementor-element elementor-element-a14ad4f elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="a14ad4f" data-element_type="section"> <div class="elementor-container elementor-column-gap-wider"> <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-8343f8d" data-id="8343f8d" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"> <div class="elementor-widget-wrap elementor-element-populated"> <div class="elementor-element elementor-element-dbbb4a0 elementor-view-default elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="dbbb4a0" data-element_type="widget" data-widget_type="icon-box.default"> <div class="elementor-widget-container"> <div class="elementor-icon-box-wrapper"> <div class="elementor-icon-box-icon"> <span class="elementor-icon">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="https://animost.com/wp-content/uploads/2023/09/is-animation-profitable-2.jpg" id="Layer_1" x="0px" y="0px" viewBox="0 0 359 360" style="enable-background:new 0 0 359 360;" xml:space="preserve"><g> <path d="M161.1,268.8H35.3c-2.2,0-4-1.8-4-4V69.2c0-9.3,7.6-16.9,16.9-16.9h12.2V40.1c0-9.3,7.6-16.9,16.9-16.9h155.1  c2.2,0,4,1.8,4,4V195c0,2.2-1.8,4-4,4s-4-1.8-4-4V31.2h-151c-4.9,0-8.9,4-8.9,8.9v16.2c0,2.2-1.8,4-4,4H48.3c-4.9,0-8.9,4-8.9,8.9  v191.5h121.7c2.2,0,4,1.8,4,4S163.3,268.8,161.1,268.8z"></path></g><g> <path d="M152.9,213.3c-2.2,0-4-1.8-4-4V86.6H119v122.7c0,2.2-1.8,4-4,4s-4-1.8-4-4V82.6c0-2.2,1.8-4,4-4h37.8c2.2,0,4,1.8,4,4  v126.7C156.9,211.5,155.1,213.3,152.9,213.3z"></path></g><g> <path d="M77.2,212.8c-2.2,0-4-1.8-4-4v-84.2c0-2.2,1.8-4,4-4H115c2.2,0,4,1.8,4,4s-1.8,4-4,4H81.2v80.2  C81.2,211,79.4,212.8,77.2,212.8z"></path></g><g> <path d="M190.7,204.8c-2.2,0-4-1.8-4-4v-39.1h-33.8c-2.2,0-4-1.8-4-4s1.8-4,4-4h37.8c2.2,0,4,1.8,4,4v43.1  C194.7,203,192.9,204.8,190.7,204.8z"></path></g><g> <path d="M232.5,300.5c-19.7,0-35.7-16-35.7-35.7s16-35.7,35.7-35.7s35.7,16,35.7,35.7S252.2,300.5,232.5,300.5z M232.5,237.1  c-15.3,0-27.7,12.4-27.7,27.7s12.4,27.7,27.7,27.7s27.7-12.4,27.7-27.7S247.8,237.1,232.5,237.1z"></path></g><g> <path d="M232.5,246.3c-2.6,0-5.1,0.5-7.5,1.6c9.3,4.1,13.6,15,9.4,24.4c-1.9,4.2-5.2,7.6-9.4,9.4c9.3,4.1,20.2-0.1,24.4-9.5  s-0.1-20.2-9.5-24.4C237.6,246.8,235.1,246.3,232.5,246.3z"></path></g><g> <path d="M244.2,338.6h-23.4c-1.8,0-3.3-1.2-3.8-2.9l-1.1-3.8c-2-6.8-6.5-12.5-12.7-15.9l-0.3-0.2c-6.1-3.6-13.3-4.7-20.1-3l-3.8,1  c-1.7,0.5-3.6-0.3-4.5-1.9l-11.7-20.3c-0.9-1.5-0.7-3.5,0.6-4.8l2.7-2.8c4.9-5.1,7.5-11.8,7.4-18.9v-0.4c0.1-7.2-2.6-13.9-7.5-19.1  l-2.7-2.8c-1.2-1.3-1.5-3.2-0.6-4.8l11.7-20.3c0.9-1.6,2.7-2.3,4.5-1.9l3.9,1c6.8,1.6,14,0.6,20.1-3.1h0.1c0.1,0,0.1-0.1,0.2-0.1  l0.1-0.1c6.1-3.5,10.6-9.1,12.7-15.9l1.1-3.8c0.5-1.7,2.1-2.9,3.8-2.9h23.4c1.8,0,3.4,1.2,3.8,2.9l1.1,3.8  c2,6.8,6.5,12.5,12.8,15.9c0,0,0.1,0,0.1,0.1l0.2,0.1c6.1,3.6,13.2,4.6,20.1,3l3.8-1c1.7-0.5,3.6,0.3,4.5,1.9l11.7,20.3  c0.9,1.5,0.7,3.5-0.6,4.8l-2.7,2.9c-4.9,5.2-7.5,11.9-7.4,19v0.2c-0.1,7.2,2.6,13.9,7.5,19.1l2.7,2.8c1.2,1.3,1.5,3.2,0.6,4.8  l-11.7,20.3c-0.9,1.6-2.7,2.3-4.5,1.9l-3.8-1c-6.8-1.6-14-0.6-20.1,3.1h-0.1l-0.1,0.1l-0.1,0.1c-6.1,3.5-10.7,9.1-12.7,15.9  l-1.1,3.8C247.6,337.4,246,338.6,244.2,338.6z M223.8,330.6h17.4l0.3-0.9c2.6-8.8,8.5-16.2,16.5-20.7l0.1-0.1  c7.9-4.7,17.2-6.1,26.1-3.9l1,0.3l8.7-15l-0.7-0.7c-6.4-6.7-9.8-15.4-9.7-24.6v-0.1c-0.1-9.2,3.3-17.9,9.6-24.6l0,0l0.7-0.7  l-8.7-15l-0.9,0.2c-9,2.2-18.2,0.8-26.1-3.9l-0.2-0.1c-8-4.5-13.8-11.8-16.5-20.6l-0.3-0.9h-17.4l-0.3,0.9  c-2.6,8.8-8.5,16.2-16.5,20.7l-0.1,0.1c-7.9,4.7-17.2,6.1-26.2,4l-1-0.3l-8.7,15l0.7,0.7c6.3,6.7,9.8,15.5,9.7,24.7v0.3  c0.1,9.1-3.3,17.8-9.7,24.5l-0.7,0.7l8.7,15l0.9-0.2c9-2.2,18.2-0.8,26.1,3.9l0.2,0.1c8,4.5,13.8,11.8,16.4,20.6L223.8,330.6z"></path></g></svg>				</span> </div> <div class="elementor-icon-box-content"> <h3 class="elementor-icon-box-title"> <span>
							Enhanced visibility into supply and demand						</span> </h3> <p class="elementor-icon-box-description">
						Configurable <strong> sourcing and demand inclusion</strong>, along with intuitive reports, facilitate easy identification of oversupplies. Real-time control over raw materials usage helps improve stock takes and eliminate the need for annual inventory checks.					</p> </div> </div> </div> </div> </div> </div> <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-38e625e" data-id="38e625e" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"> <div class="elementor-widget-wrap elementor-element-populated"> <div class="elementor-element elementor-element-0c6cf97 elementor-view-default elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="0c6cf97" data-element_type="widget" data-widget_type="icon-box.default"> <div class="elementor-widget-container"> <div class="elementor-icon-box-wrapper"> <div class="elementor-icon-box-icon"> <span class="elementor-icon">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="efbdfc36-6e88-4662-bc59-4f8b3d026986" x="0px" y="0px" viewBox="0 0 359 360" style="enable-background:new 0 0 359 360;" xml:space="preserve"><path d="M274.1,226.1c-2.2,0-4-1.8-4-4V58.2h20.2l-32-37.8l-32,37.8h20.2v43.8c0,2.2-1.8,4-4,4s-4-1.8-4-4V66.2h-29.5l49.3-58.2 l49.3,58.2h-29.5v155.9C278.1,224.3,276.3,226.1,274.1,226.1z"></path><path d="M111.9,354.2L62.6,296h29.5V140.2c0-2.2,1.8-4,4-4s4,1.8,4,4V304H79.9l32,37.8l32-37.8h-20.2v-43.8c0-2.2,1.8-4,4-4 s4,1.8,4,4V296h29.5L111.9,354.2z"></path><path d="M242.5,264.8H127.7c-2.2,0-4-1.8-4-4V102.1c0-2.2,1.8-4,4-4h114.8c2.2,0,4,1.8,4,4v158.7C246.5,263,244.7,264.8,242.5,264.8 z M131.7,256.8h106.8V106.1H131.7L131.7,256.8z"></path><rect x="143.8" y="118.2" width="82.6" height="28"></rect><path d="M167.5,190.9h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S169.7,190.9,167.5,190.9z"></path><path d="M189.2,190.9H181c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S191.4,190.9,189.2,190.9z"></path><path d="M210.9,190.9h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S213.1,190.9,210.9,190.9z"></path><path d="M167.5,210.1h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S169.7,210.1,167.5,210.1z"></path><path d="M189.2,210.1H181c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S191.4,210.1,189.2,210.1z"></path><path d="M210.9,210.1h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S213.1,210.1,210.9,210.1z"></path><path d="M167.5,229.4h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S169.7,229.4,167.5,229.4z"></path><path d="M189.2,229.4H181c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S191.4,229.4,189.2,229.4z"></path><path d="M210.9,229.4h-8.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h8.2c2.2,0,4,1.8,4,4S213.1,229.4,210.9,229.4z"></path><path d="M96.4,91c-11,0-20-9-20-20c0-2.2,1.8-4,4-4s4,1.8,4,4c-0.5,6.6,4.4,12.4,11,12.9s12.4-4.4,12.9-11c0.1-0.7,0.1-1.3,0-2 c0-5.7-3.6-9-13.2-12.2c-4.6-1.5-18.7-6.1-18.7-19.8c-0.7-11,7.7-20.5,18.7-21.2s20.5,7.7,21.2,18.7c0.1,0.8,0.1,1.7,0,2.5 c0,2.2-1.8,4-4,4s-4-1.8-4-4c0.5-6.6-4.4-12.4-11-12.9s-12.4,4.4-12.9,11c-0.1,0.7-0.1,1.3,0,2c0,3.7,1.5,8.3,13.2,12.2 c8.7,2.8,18.7,7.7,18.7,19.8C116.3,82,107.4,91,96.4,91z"></path><path d="M96.4,27.3c-2.2,0-4-1.8-4-4v-9c0-2.2,1.8-4,4-4s4,1.8,4,4v9C100.4,25.5,98.6,27.3,96.4,27.3z"></path><path d="M96.4,100c-2.2,0-4-1.8-4-4v-9c0-2.2,1.8-4,4-4s4,1.8,4,4v9C100.4,98.2,98.6,100,96.4,100z"></path><path d="M273.9,343c-11,0-20-8.9-20-20c0-2.2,1.8-4,4-4s4,1.8,4,4c0.6,6.6,6.4,11.5,13,10.9c5.8-0.5,10.4-5.1,10.9-10.9 c0-5.7-3.6-9-13.2-12.2c-4.6-1.5-18.7-6.1-18.7-19.8c-0.7-11,7.6-20.6,18.6-21.3s20.6,7.6,21.3,18.6c0.1,0.9,0.1,1.8,0,2.7 c0,2.2-1.8,4-4,4s-4-1.8-4-4c0.6-6.6-4.3-12.4-10.9-13c-6.6-0.6-12.4,4.3-13,10.9c-0.1,0.7-0.1,1.4,0,2.1c0,3.6,1.5,8.3,13.2,12.1 c8.7,2.9,18.7,7.7,18.7,19.8C293.8,334,284.9,343,273.9,343z"></path><path d="M273.9,279.3c-2.2,0-4-1.8-4-4v-9c0-2.2,1.8-4,4-4s4,1.8,4,4v9C277.9,277.5,276.1,279.3,273.9,279.3z"></path><path d="M273.9,352c-2.2,0-4-1.8-4-4v-9c0-2.2,1.8-4,4-4s4,1.8,4,4v9C277.9,350.2,276.1,352,273.9,352z"></path></svg>				</span> </div> <div class="elementor-icon-box-content"> <h3 class="elementor-icon-box-title"> <span>
							Optimized inventory management						</span> </h3> <p class="elementor-icon-box-description">
						WMS goes beyond basic warehousing. It uses smart logic to set stock levels for both new and existing items, preventing stockouts and wasted space.  By analyzing past sales data and filtering out exceptions, it <strong>predicts what you'll need and when</strong>, ensuring a well-oiled warehouse operation. 					</p> </div> </div> </div> </div> </div> </div> </div> </section>	
				<div class="elementor-container elementor-column-gap-wider"> <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-4e137ed" data-id="4e137ed" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"> <div class="elementor-widget-wrap elementor-element-populated"> <div class="elementor-element elementor-element-672477b elementor-view-default elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="672477b" data-element_type="widget" data-widget_type="icon-box.default"> <div class="elementor-widget-container"> <div class="elementor-icon-box-wrapper"> <div class="elementor-icon-box-icon"> <span class="elementor-icon">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Layer_1" x="0px" y="0px" viewBox="0 0 359 360" style="enable-background:new 0 0 359 360;" xml:space="preserve"><path d="M151,220.3c-2.2,0-4-1.8-4-4c0-1.4,0.7-2.6,1.8-3.4c7.7-4.9,9.9-15.1,5-22.7c-4.9-7.7-15.1-9.9-22.7-5 c-2.6,1.6-4.6,3.9-5.9,6.7c-1,2-3.4,2.8-5.3,1.8c-2-1-2.8-3.4-1.8-5.3c5.9-12.1,20.5-17.2,32.7-11.3c12.1,5.9,17.2,20.5,11.3,32.7 c-2,4.1-5,7.5-8.8,9.9C152.5,220.1,151.8,220.3,151,220.3z"></path><path d="M267.8,223.5c-13.5,0-24.5-11-24.5-24.5c0-13.5,11-24.5,24.5-24.5c13.5,0,24.4,10.9,24.5,24.4 C292.2,212.5,281.3,223.5,267.8,223.5z M267.8,182.6c-9.1,0-16.5,7.4-16.5,16.5c0,9.1,7.4,16.5,16.5,16.5s16.5-7.4,16.5-16.5 c0,0,0,0,0,0C284.2,189.9,276.9,182.6,267.8,182.6z"></path><path d="M267.8,182.6c-2.2,0-4-1.8-4-4v-105c0-5.8-4.7-10.5-10.5-10.5H99.2c-5.8,0-10.5,4.7-10.5,10.5V170c0,2.2-1.8,4-4,4 s-4-1.8-4-4V73.6c0-10.2,8.3-18.5,18.5-18.5h154.1c10.2,0,18.5,8.3,18.5,18.5v105C271.8,180.8,270,182.6,267.8,182.6z"></path><path d="M247.3,203h-86.8c-2.2,0-4-1.8-4-4s1.8-4,4-4h86.8c2.2,0,4,1.8,4,4S249.5,203,247.3,203z"></path><path d="M326.7,167.8h-26.1c-2.2,0-4-1.8-4-4s1.8-4,4-4h26.1c2.2,0,4,1.8,4,4S328.9,167.8,326.7,167.8z"></path><path d="M328.7,203h-40.5c-2.2,0-4-1.8-4-4s1.8-4,4-4h36.5v-7.1c0-26.7-6.7-48.4-14.2-70.2c-3.3-8.9-6.7-12.1-13-12.1h-29.7 c-2.2,0-4-1.8-4-4s1.8-4,4-4h29.7c12.4,0,17.4,8.8,20.5,17.4c7.8,22.5,14.7,44.9,14.7,72.8V199C332.7,201.2,330.9,203,328.7,203z"></path><path d="M84.3,310.4c-0.7,0-1.4-0.2-2-0.5l-53-30.6c-1.2-0.7-2-2-2-3.5v-61.2c0-1.4,0.8-2.8,2-3.5l53-30.1c1.2-0.7,2.8-0.7,4,0 l53,30.1c1.9,1.1,2.6,3.5,1.5,5.5c-0.4,0.6-0.9,1.1-1.5,1.5l-53,30.6c-2,1-4.4,0.3-5.4-1.7c-1-1.8-0.4-4.1,1.4-5.2l47-27.1l-45-25.5 l-49,27.8v56.6l51,29.5c1.9,1.1,2.6,3.5,1.5,5.5C87.1,309.7,85.7,310.4,84.3,310.4L84.3,310.4z"></path><path d="M84.3,310.4c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l51-29.5v-58.9c0-2.2,1.8-4,4-4s4,1.8,4,4v61.2c0,1.4-0.8,2.7-2,3.5 l-53,30.6C85.7,310.2,85,310.4,84.3,310.4z"></path><path d="M84.3,289.9c-2.2,0-4-1.8-4-4v-40.7c0-2.2,1.8-4,4-4s4,1.8,4,4v40.7C88.3,288.1,86.5,289.9,84.3,289.9z"></path><path d="M231.1,294.9c-2.2,0-4-1.8-4-4v-12.7h-17.2c-2.2,0-4-1.8-4-4s1.8-4,4-4h21.2c2.2,0,4,1.8,4,4v8.1l22.1-18.7l-22.1-18.7v8.1 c0,2.2-1.8,4-4,4h0h-21.3c-2.2,0-4-1.8-4-4s1.8-4,4-4h17.3v-12.7c0-2.2,1.8-4,4.1-3.9c0.9,0,1.8,0.3,2.5,0.9l32.4,27.3 c1.7,1.4,1.9,3.9,0.5,5.6c-0.1,0.2-0.3,0.3-0.5,0.5L233.6,294C232.9,294.6,232,294.9,231.1,294.9z"></path><path d="M197,276.9c-0.2,0-0.4,0-0.6-0.1c-0.2,0-0.4-0.1-0.6-0.2c-0.2-0.1-0.4-0.2-0.6-0.3c-0.2-0.1-0.3-0.3-0.5-0.4 c-1.3-1.3-1.3-3.3,0-4.6c0,0,0,0,0,0c0.2-0.2,0.3-0.3,0.5-0.4c0.2-0.1,0.4-0.2,0.6-0.3c0.8-0.3,1.7-0.3,2.5,0 c0.2,0.1,0.4,0.2,0.6,0.3c0.2,0.1,0.3,0.3,0.5,0.4c0.6,0.6,1,1.4,1,2.3c0,0.2,0,0.4-0.1,0.6c0,0.2-0.1,0.4-0.2,0.6 c-0.1,0.2-0.2,0.4-0.3,0.6c-0.1,0.2-0.3,0.3-0.4,0.5C198.7,276.5,197.9,276.9,197,276.9z"></path><path d="M178.8,273.6c0-1.8,1.5-3.3,3.3-3.3c0,0,0,0,0,0l0,0c1.8,0,3.3,1.5,3.3,3.3l0,0c0,1.8-1.5,3.3-3.3,3.3l0,0 C180.3,276.9,178.8,275.4,178.8,273.6C178.8,273.6,178.8,273.6,178.8,273.6z M163.8,273.6c0-1.8,1.4-3.3,3.2-3.3c0,0,0,0,0,0l0,0 c1.8,0,3.3,1.5,3.3,3.3l0,0c0,1.8-1.5,3.3-3.3,3.3l0,0C165.3,276.8,163.8,275.4,163.8,273.6L163.8,273.6z"></path><path d="M152.1,276.9c-1.8,0-3.3-1.5-3.3-3.3c0-0.9,0.3-1.7,1-2.3c0.2-0.2,0.3-0.3,0.5-0.4c0.4-0.2,0.8-0.4,1.2-0.5 c0.4-0.1,0.9-0.1,1.3,0c0.2,0,0.4,0.1,0.6,0.2c0.2,0.1,0.4,0.2,0.6,0.3c0.2,0.1,0.3,0.3,0.5,0.4c1.3,1.3,1.3,3.3,0,4.6 C153.8,276.5,153,276.8,152.1,276.9L152.1,276.9z"></path><polygon points="43.7,221.8 43.7,268.7 60.3,278.3 60.3,230.3 98.7,206.9 84.3,198.8 "></polygon></svg>				</span> </div> <div class="elementor-icon-box-content"> <h3 class="elementor-icon-box-title"> <span>
							Speedy delivery through workflow automation						</span> </h3> <p class="elementor-icon-box-description">
						The Warehouse Management System  utilizes advanced workflow automation to enable just-in-time <strong>(JIT)</strong> delivery, manage products with expiration dates, and sequence shipments. It creates a warehouse model and recommends actions based on factors such as <strong>bin location capacity</strong>, forklift constraints, and warehouse activity.					</p> </div> </div> </div> </div> </div> </div> <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-2d15c66" data-id="2d15c66" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"> <div class="elementor-widget-wrap elementor-element-populated"> <div class="elementor-element elementor-element-d181c47 elementor-view-default elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="d181c47" data-element_type="widget" data-widget_type="icon-box.default"> <div class="elementor-widget-container"> <div class="elementor-icon-box-wrapper"> <div class="elementor-icon-box-icon"> <span class="elementor-icon">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="bfaa26f3-1352-4db3-ae16-694b4a9b5f15" x="0px" y="0px" viewBox="0 0 359 360" style="enable-background:new 0 0 359 360;" xml:space="preserve"><path d="M224.8,309.9c-0.7,0-1.4-0.2-2-0.5L77.9,225.7c-1.9-1.1-2.6-3.6-1.5-5.5s3.6-2.6,5.5-1.5l145,83.7c1.9,1.1,2.6,3.6,1.5,5.5 C227.6,309.1,226.3,309.9,224.8,309.9L224.8,309.9z"></path><path d="M79.9,226.2c-2.2,0-4-1.8-4-4V84.4c0-2.2,1.8-4,4-4s4,1.8,4,4v137.8C83.9,224.4,82.1,226.2,79.9,226.2z"></path><path d="M93.9,83.2c-1.1,0-2.1-0.4-2.9-1.2L79.9,70.9L68.7,82.1c-1.6,1.6-4.1,1.6-5.7,0c-1.6-1.6-1.6-4.1,0-5.7l14-14 c1.6-1.6,4.1-1.6,5.7,0c0,0,0,0,0,0l14,14c1.6,1.6,1.6,4.1,0,5.7C96,82.8,95,83.2,93.9,83.2L93.9,83.2z"></path><path d="M225.7,323.3c-2.2,0.1-4.1-1.6-4.2-3.8c-0.1-2.2,1.6-4.1,3.8-4.2l15-1.6l-2.4-7.6c-0.6-2.1,0.5-4.4,2.6-5s4.4,0.5,5,2.6 l3.8,12.3c0.3,1.1,0.2,2.4-0.5,3.4c-0.7,1-1.7,1.7-2.9,1.8l-19.8,2.1C226,323.3,225.8,323.3,225.7,323.3z"></path><path d="M46.2,247.6c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l12.9-7.4c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0L48.2,247 C47.6,247.4,46.9,247.6,46.2,247.6z"></path><path d="M64.2,257.5c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.7,2-3.5l12.9-7.4c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0L66.2,257 C65.6,257.3,64.9,257.5,64.2,257.5z"></path><path d="M82.2,267.4c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.7,2-3.5l12.9-7.4c1.9-1.1,4.4-0.4,5.5,1.5c1.1,1.9,0.4,4.4-1.5,5.5l-12.9,7.5 C83.6,267.3,82.9,267.4,82.2,267.4z"></path><path d="M100.2,277.4c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.7,2-3.5l12.9-7.5c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0l-12.9,7.4 C101.6,277.2,100.9,277.4,100.2,277.4z"></path><path d="M118.2,287.3c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.7,2-3.5l12.9-7.5c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0l-12.9,7.4 C119.6,287.1,118.9,287.3,118.2,287.3z"></path><path d="M136.2,297.2c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l12.9-7.4c2-1,4.4-0.3,5.4,1.7c1,1.8,0.4,4.1-1.4,5.2l-12.9,7.5 C137.6,297,136.9,297.2,136.2,297.2z"></path><path d="M154.2,307.2c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l12.9-7.5c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0l-12.9,7.5 C155.6,307,154.9,307.2,154.2,307.2z"></path><path d="M171.6,317.1c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l12.9-7.5c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0l-12.9,7.5 C173,316.9,172.3,317.1,171.6,317.1z"></path><path d="M188.9,327c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.7,2-3.5l12.9-7.5c1.9-1.1,4.4-0.4,5.5,1.5s0.4,4.4-1.5,5.5l0,0l-12.9,7.5 C190.3,326.8,189.6,327,188.9,327z"></path><path d="M182.2,108.3c-0.7,0-1.4-0.2-2-0.5l-60.9-35.2c-1.9-1.1-2.6-3.5-1.5-5.5c0.4-0.6,0.9-1.1,1.5-1.5l60.9-35.2 c1.2-0.7,2.8-0.7,4,0l60.9,35.2c1.9,1.1,2.6,3.5,1.5,5.5c-0.4,0.6-0.9,1.1-1.5,1.5l-60.9,35.2C183.6,108.1,182.9,108.3,182.2,108.3z  M129.3,69.2l52.9,30.5l52.9-30.6l-52.9-30.5L129.3,69.2z"></path><path d="M182.2,47.8L182.2,47.8l37,21.4l-37,21.4l0,0C189.1,77.1,189.1,61.2,182.2,47.8z"></path><path d="M243.1,128.4L243.1,128.4l37,21.4l-37,21.4l0,0C250,157.7,250,141.8,243.1,128.4z"></path><path d="M172.1,149.2c-0.7,0-1.4-0.2-2-0.5l-50.8-29.4c-1.2-0.7-2-2-2-3.5V69.2c0-2.2,1.8-4,4-4s4,1.8,4,4v44.4l48.8,28.2 c1.9,1.1,2.6,3.6,1.5,5.5C174.8,148.5,173.5,149.2,172.1,149.2z"></path><path d="M182.2,154.7c-2.2,0-4-1.8-4-4c0-1.4,0.8-2.8,2-3.5l60.9-35.2c1.9-1.2,4.3-0.6,5.5,1.2c1.2,1.9,0.6,4.3-1.2,5.5 c-0.1,0.1-0.2,0.1-0.3,0.2l-60.9,35.2C183.6,154.6,182.9,154.7,182.2,154.7z"></path><path d="M170.9,195.7c-0.7,0-1.4-0.2-2-0.5l-49.6-28.7c-1.2-0.7-2-2-2-3.5v-46.7c0-2.2,1.8-4,4-4s4,1.8,4,4v44.4l47.6,27.5 c1.9,1.1,2.6,3.6,1.5,5.5C173.6,194.9,172.3,195.7,170.9,195.7L170.9,195.7z"></path><path d="M170.3,242.1c-0.7,0-1.4-0.2-2-0.5l-49.1-28.6c-1.2-0.7-2-2-2-3.5v-46.7c0-2.2,1.8-4,4-4s4,1.8,4,4v44.4l47.1,27.5 c1.9,1.1,2.5,3.6,1.4,5.5C173.1,241.3,171.8,242,170.3,242.1L170.3,242.1z"></path><path d="M182.2,132.4c-2.2,0-4-1.8-4-4v-24.1c0-2.2,1.8-4,4-4s4,1.8,4,4v24.1C186.2,130.6,184.4,132.4,182.2,132.4z"></path><path d="M243.1,189.9c-0.7,0-1.4-0.2-2-0.5l-60.9-35.2c-1.9-1.1-2.6-3.6-1.5-5.5s3.6-2.6,5.5-1.5l58.9,34l52.9-30.5L241.1,119 c-2-1-2.7-3.4-1.7-5.4c1-2,3.4-2.7,5.4-1.7c0.1,0.1,0.2,0.1,0.3,0.2l60.9,35.2c1.9,1.1,2.6,3.5,1.5,5.5c-0.4,0.6-0.9,1.1-1.5,1.5 l-60.9,35.2C244.5,189.7,243.8,189.9,243.1,189.9z"></path><path d="M243.1,236.6c-0.7,0-1.4-0.2-2-0.5l-60.9-35.2c-1.2-0.7-2-2-2-3.5v-46.7c0-2.2,1.8-4,4-4s4,1.8,4,4v44.4l56.9,32.9 l56.9-32.9v-44.4c0-2.2,1.8-4,4-4s4,1.8,4,4v46.7c0,1.4-0.8,2.8-2,3.5l-60.9,35.2C244.5,236.4,243.8,236.6,243.1,236.6z"></path><path d="M243.1,283.8c-0.7,0-1.4-0.2-2-0.5l-60.9-35.2c-1.2-0.7-2-2-2-3.5v-46.7c0-2.2,1.8-4,4-4s4,1.8,4,4v44.4l56.9,32.8 l56.9-32.8v-44.4c0-2.2,1.8-4,4-4s4,1.8,4,4v46.7c0,1.4-0.8,2.7-2,3.5l-60.9,35.2C244.5,283.6,243.8,283.8,243.1,283.8z"></path><path d="M243.1,214c-2.2,0-4-1.8-4-4v-24.1c0-2.2,1.8-4,4-4s4,1.8,4,4V210C247.1,212.2,245.3,214,243.1,214z"></path><path d="M243.1,260.3c-2.2,0-4-1.8-4-4v-24.1c0-2.2,1.8-4,4-4s4,1.8,4,4v24.1C247.1,258.5,245.3,260.3,243.1,260.3z"></path><path d="M243.1,107.3c-2.2,0-4-1.8-4-4V69.2c0-2.2,1.8-4,4-4s4,1.8,4,4v34.1C247.1,105.5,245.3,107.3,243.1,107.3z"></path></svg>				</span> </div> <div class="elementor-icon-box-content"> <h3 class="elementor-icon-box-title"> <span>
							Efficient stock keeping 						</span> </h3> <p class="elementor-icon-box-description">
						WMS offers various transaction processing options, including <strong>desktop and mobile devices equipped with RFID </strong>technology for real-time inventory updates and accurate stock labeling. Barcoding applications streamline inventory transactions, reducing errors in stock selection and tracking.					</p> </div> </div> </div> </div> </div> </div> </div>
			<footer class="footer">
  <div class="footer-container">
    <p>© 2025 Your Company. All rights reserved.</p>
    <div class="social-icons">
      <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
      <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
  </div>
</footer>

                    </div>
            </div>
            <!-- Add more cards as needed -->
        </div>
    </div>
</body>
</html>
