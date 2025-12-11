<?php
require_once __DIR__ . '/config.php';

$about = $pdo->query('SELECT * FROM about ORDER BY created_at DESC')->fetchAll();
$skills = $pdo->query('SELECT * FROM skills ORDER BY created_at DESC')->fetchAll();
$projects = $pdo->query('SELECT * FROM projects ORDER BY created_at DESC')->fetchAll();
$education = $pdo->query('SELECT * FROM education ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE HTML>
<html>
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>axe1a - Portfolio</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Portfolio of axe1a - Computer Science Student" />
	<meta name="keywords" content="software engineer, computer science, portfolio" />
	<meta name="author" content="axe1a" />

	<link href="https://fonts.googleapis.com/css?family=Quicksand:300,400,500,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700" rel="stylesheet">
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="css/animate.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Flexslider  -->
	<link rel="stylesheet" href="css/flexslider.css">
	<!-- Flaticons  -->
	<link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
	<!-- Owl Carousel -->
	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">
	<!-- Theme style  -->
	<link rel="stylesheet" href="css/style.css">

	<!-- Modernizr JS -->
	<script src="js/modernizr-2.6.2.min.js"></script>

	</head>
	<body>
	<div id="colorlib-page">
		<div class="container-wrap">
		<a href="#" class="js-colorlib-nav-toggle colorlib-nav-toggle" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar"><i></i></a>
		<aside id="colorlib-aside" role="complementary" class="border js-fullheight">
			<div class="text-center">
				<div class="author-img" style="background-image: url(images/about.png);"></div>
				<h1 id="colorlib-logo"><a href="index.php">axe1a</a></h1>
				<span class="position"><a href="#">Computer Science Student</a><br>Philippines</span>
			</div>
			<nav id="colorlib-main-menu" role="navigation" class="navbar">
				<div id="navbar" class="collapse">
					<ul>
						<li class="active"><a href="#" data-nav-section="home">Home</a></li>
						<li><a href="#" data-nav-section="about">About</a></li>
						<li><a href="#" data-nav-section="skills">Skills</a></li>
						<li><a href="#" data-nav-section="projects">Projects</a></li>
						<li><a href="#" data-nav-section="education">Education</a></li>
						<li><a href="#" data-nav-section="experience">Experience</a></li>
					</ul>
				</div>
			</nav>

			<div class="colorlib-footer">
				<p><small>&copy; 
Copyright <script>document.write(new Date().getFullYear());</script> All rights reserved. Made with <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
</small></p>
				<ul>
					<li><a href="https://www.linkedin.com/in/alexa-barzaga-721085326/" target="_blank"><i class="icon-linkedin2"></i></a></li>
					<li><a href="mailto:alexaebarzaga@gmail.com"><i class="icon-mail"></i></a></li>
				</ul>
			</div>

		</aside>

		<div id="colorlib-main">
			<section id="colorlib-hero" class="js-fullheight" data-section="home">
				<div class="flexslider js-fullheight">
					<ul class="slides">
				   	<li style="background-image: url(images/img_bg_1.png);">
				   		<div class="overlay"></div>
				   		<div class="container-fluid">
				   			<div class="row">
					   			<div class="col-md-6 col-md-offset-3 col-md-pull-3 col-sm-12 col-xs-12 js-fullheight slider-text">
					   				<div class="slider-text-inner js-fullheight">
					   					<div class="desc">
						   					<h1 style="color:white">Hi! <br>I'm axe1a</h1>
						   					<h2 style="color:white">An undergraduate Computer Science student from Emilio Aguinaldo College Cavite.</h2>
											</div>
					   				</div>
					   			</div>
					   		</div>
				   		</div>
				   	</li>
				   	<li style="background-image: url(images/img_bg_2.png);">
				   		<div class="overlay"></div>
				   		<div class="container-fluid">
				   			<div class="row">
					   			<div class="col-md-6 col-md-offset-3 col-md-pull-3 col-sm-12 col-xs-12 js-fullheight slider-text">
					   				<div class="slider-text-inner">
					   					<div class="desc">
						   					<h1 style="color:white">I am <br>a Developer</h1>
												<h2 style="color:white">Data Engineer. Software Developer. Leader.</h2>
											</div>
					   				</div>
					   			</div>
					   		</div>
				   		</div>
				   	</li>
				   </ul>
			  	</div>
			</section>

			<section class="colorlib-about" data-section="about">
				<div class="colorlib-narrow-content">
					<div class="row">
						<div class="col-md-12">
							<div class="row row-pt-md">
								<div class="col-md-8 col-md-offset-2 colorlib-heading text-center">
									<h2>About Me</h2>
								</div>
							</div>
							<?php if ($about): ?>
								<?php foreach ($about as $a): ?>
									<div class="row">
										<div class="col-md-8 col-md-offset-2">
											<p><?= nl2br(htmlspecialchars($a['content'])) ?></p>
											<?php if ($a['image']): ?><p><img src="<?=htmlspecialchars($a['image'])?>" alt="about image" style="max-width:400px;width:100%;border-radius:4px"></p><?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<p style="text-align:center">No about content yet.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<section class="colorlib-skills" data-section="skills">
				<div class="colorlib-narrow-content">
					<div class="row">
						<div class="col-md-6 col-md-offset-3 col-md-pull-3">
							<span class="heading-meta">What I do</span>
							<h2>My Skills</h2>
							<?php if ($skills): ?>
								<?php foreach ($skills as $s): ?>
									<div style="margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #eee">
										<div class="feather">
											<span class="icon"><i class="icon-layers"></i></span>
											<h3><?=htmlspecialchars($s['name'])?></h3>
											<p class="colorlib-lead" style="color:#666"><?=htmlspecialchars($s['level'])?></p>
											<p><?=htmlspecialchars($s['description'])?></p>
											<?php if ($s['image']): ?><p><img src="<?=htmlspecialchars($s['image'])?>" alt="skill icon" style="max-width:80px;width:auto"></p><?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<p>No skills yet.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<section class="colorlib-work" data-section="projects">
				<div class="colorlib-narrow-content">
					<div class="row">
						<div class="col-md-12">
							<div class="row row-pt-md">
								<div class="col-md-8 col-md-offset-2 colorlib-heading text-center">
									<h2>Projects</h2>
								</div>
							</div>
							<?php if ($projects): ?>
								<?php foreach ($projects as $p): ?>
									<div class="row row-bottom-padded-sm" style="margin-bottom:30px">
										<div class="col-md-12">
											<div class="project-entry" style="border-bottom:1px solid #eee;padding-bottom:20px">
												<a href="<?=htmlspecialchars($p['link'] ?: '#')?>" target="<?=$p['link'] ? '_blank' : '_self'?>">
													<h3><?=htmlspecialchars($p['title'])?></h3>
												</a>
												<?php if ($p['image']): ?><div style="margin:10px 0"><img src="<?=htmlspecialchars($p['image'])?>" alt="project" style="max-width:600px;width:auto;display:block;border-radius:4px"></div><?php endif; ?>
												<p><?=nl2br(htmlspecialchars($p['description']))?></p>
												<?php if ($p['link']): ?><p><a href="<?=htmlspecialchars($p['link'])?>" target="_blank">View Project →</a></p><?php endif; ?>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<p>No projects yet.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<section class="colorlib-education" data-section="education">
				<div class="colorlib-narrow-content">
					<div class="row">
						<div class="col-md-6 col-md-offset-3 col-md-pull-3">
							<span class="heading-meta">School</span>
							<h2>Education & Certifications</h2>
							<?php if ($education): ?>
								<?php foreach ($education as $e): ?>
									<div style="margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #eee">
										<div>
											<span class="colorlib-date"><?=htmlspecialchars($e['start_year'])?> - <?=htmlspecialchars($e['end_year'])?></span>
											<h3><?=htmlspecialchars($e['institution'])?></h3>
											<p class="colorlib-lead" style="color:#2c98f0"><?=htmlspecialchars($e['degree'])?></p>
											<p><?=htmlspecialchars($e['description'])?></p>
											<?php if ($e['image']): ?><p><img src="<?=htmlspecialchars($e['image'])?>" alt="certificate" style="max-width:200px;width:100%;border-radius:4px"></p><?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<p>No education entries yet.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<section class="colorlib-contact" data-section="contact">
				<div class="colorlib-narrow-content">
					<div class="row">
						<div class="col-md-12">
							<div class="row row-pt-md">
								<div class="col-md-8 col-md-offset-2 colorlib-heading text-center">
									<h2>Admin</h2>
									<p><a href="admin/login.php" class="btn btn-primary">Admin Login</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

		</div>
	</div>

	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>
	<!-- jQuery Easing -->
	<script src="js/jquery.easing.1.3.js"></script>
	<!-- Bootstrap -->
	<script src="js/bootstrap.min.js"></script>
	<!-- Waypoints -->
	<script src="js/jquery.waypoints.min.js"></script>
	<!-- Flexslider -->
	<script src="js/jquery.flexslider-min.js"></script>
	<!-- Owl carousel -->
	<script src="js/owl.carousel.min.js"></script>
	<!-- Counters -->
	<script src="js/jquery.countTo.js"></script>
	
	<!-- MAIN JS -->
	<script src="js/main.js"></script>

	</body>
</html>
