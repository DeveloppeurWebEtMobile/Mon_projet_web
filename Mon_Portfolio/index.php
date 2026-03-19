<?php

	try {
		$bd = new PDO('mysql:host=localhost;dbname=portfolio','root','');
	} catch (\Exception $e) {
		echo'Error : '.$e->exception();
	}

	if (isset($_POST['envoie'])) {
		if (!empty($_POST['nom']) AND !empty($_POST['email']) AND !empty($_POST['objet']) AND !empty($_POST['message'])) {
			
			$nom = htmlspecialchars($_POST['nom']);
			$email = htmlspecialchars($_POST['email']);
			$objet = htmlspecialchars($_POST['objet']);
			$message = htmlspecialchars($_POST['message']);

			$insertion = $bd->prepare('INSERT INTO boite(nom,email,objet,message) VALUES(?,?,?,?)');
			$insertion->execute(array($nom,$email,$objet,$message));

			if ($insertion) {
				echo "<script>alert(\"Informations envoyées avec succès  !\")</script>";
			}else {
				echo "<script>alert(\"Erreur de l\'envoie des informations !\")</script>";
			}
		}else {
			echo "<script>alert(\"Veuillez remplir tous les champs !\")</script>";
		}
	}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="./themify-icons/themify-icons.css">
	<link rel="stylesheet" type="text/css" href="css/skins/color-1.css">
	<link rel="shortcut icon" href="images/Affiche.jpg" type="image/x-icon">
	<title></title>
</head>
<body>
	<!-- ===== Main Container Satrt =====-->
	<div class="main-container">
		<!-- ===== Aside Satrt =====-->
		<div class="aside">
			<div class="logo"> 
				<a href="#"><span>J</span>ordan</a>
			</div>
			<div class="nav-toggler">
				<span></span>
			</div>
			<nav>
				<ul>
					<li><a href="#home" onclick="showContent('home')"><i class="fa ti-home"></i>Accueil</a></li>
					<li><a href="#about" onclick="showContent('about')"><i class="fa ti-user"></i>A propos</a></li>
					<li><a href="#services" onclick="showContent('services')"><i class="fa ti-list"></i>Services</a></li>
					<li><a href="#projets" onclick="showContent('projets')"><i class="fa ti-briefcase"></i>Projets</a></li>
					<li><a href="#contact" onclick="showContent('contact')"><i class="fa ti-comments"></i>Contact</a></li>
				</ul>
			</nav>
			<div class="courrier">HK</div>
			<p class="courrier_texte">huguesjordankoudahoua@gmail.com</p>
		</div>
		<!-- ===== Aside End =====-->
		<!-- ===== Main Content Start =====-->
		<div class="main-content">
		<!-- ===== Home Section Start =====-->
		<section class="home section" id="home">
			<div class="container">
				<div class="row">
					<div class="home-info padd-15">
						<h3 class="hello">Salut, mon nom est <span class="name">Jordan KOUDAHOUA</span></h3>
						<h3 class="my-profession">Je suis un <span class="typing">Web designer</span></h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
						tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
						quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
						consequat.</p>
						<a href="#contact" class="btn hire-me">A propos de moi</a>
					</div>
					<div class="home-img padd-15">
						<img src="images/profile.png">
					</div>
				</div>
			</div>
		</section>
		<!-- ===== Home Section End =====-->
		<!-- ===== About Section Start =====-->

		<div class="about section" id="about">
			<div class="container">
				<div class="row">
					<div class="section-title padd-15">
						<h2>A propos</h2>
					</div>
				</div>
				<div class="row">
					<div class="about-content padd-15">
						<div class="row">
							<div class="about-text padd-15">
								<h3>Je suis Hugues KOUDAHOUA et <span> un Développeur Web et Mobile</span></h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit.
								Culpa omnis labore, quaerat delectus molestias, sed deserunt
								eveniet nulla itaque nobis sit odit voluptatem ipsam, accusantium
								commodi inventore tenetur repellat modi quae a. Consequatur,
								similique cumque minus totam magnam consequuntur provident fuga
								eum qui incidunt placeat dicta ut quasi animi iste facilis
								inventore. Pariatur, qui fugit.</p>
							</div>
						</div>
						<div class="row">
							<div class="personal-info padd-15">
								<div class="row">
									<div class="info-item">
										<p>Anniversaire : <span>1 Avril 2006</span></p>
									</div>
									<div class="info-item">
										<p>Âge : <span>19</span></p>
									</div>
									<div class="info-item">
										<p>Site web : <span>www.domain.com</span></p>
									</div>
									<div class="info-item">
										<p>Degree : <span>CS</span></p>
									</div>
									<div class="info-item">
										<p>Email : <span>huguesjordan@gmail.com</span></p>
									</div>
									<div class="info-item">
										<p>Tel : <span>+229 63692871</span></p>
									</div>
									<div class="info-item">
										<p>Ville : <span>Lokossa</span></p>
									</div>
									<div class="info-item">
										<p>Freelance : <span>Available</span></p>
									</div>
								</div>
							</div>
							<!-- <div class="skills padd-15">
								<div class="row">
									<div class="skill-item padd-15">
										<h5>JS</h5>
										<div class="progress">
											<div class="progress-in" style="width: 86%;"></div>
											<div class="skill-percent">86%</div>
										</div>
									</div>

									<div class="skill-item padd-15">
										<h5>PHP</h5>
										<div class="progress">
											<div class="progress-in" style="width: 66%;"></div>
											<div class="skill-percent">66%</div>
										</div>
									</div>

									<div class="skill-item padd-15">
										<h5>HTML</h5>
										<div class="progress">
											<div class="progress-in" style="width: 96%;"></div>
											<div class="skill-percent">96%</div>
										</div>
									</div>

									<div class="skill-item padd-15">
										<h5>Bootstrap</h5>
										<div class="progress">
											<div class="progress-in" style="width: 76%;"></div>
											<div class="skill-percent">76%</div>
										</div>
									</div>
								</div>
							</div> -->
						</div>

						<div class="box_cercle">
							<div class="circular_progress">
								<p class="progress_text">HTML</p>
								<span class="progress_value">0%</span>
							</div>
							
							<div class="circular_progress2">
								<p class="progress_text2">CSS</p>
								<span class="progress_value2">0%</span>
							</div>
							
							<div class="circular_progress3">
								<p class="progress_text3">JS</p>
								<span class="progress_value3">0%</span>
							</div>

							<div class="circular_progress4">
								<p class="progress_text4">PHP</p>
								<span class="progress_value4">0%</span>
							</div>
						</div>

						<div class="row">
							<div class="buttons padd-15">
								<a href="#" class="btn">Téléchargez le CV</a>
								<a href="#contact" class="btn hire-me" style="margin-left: 1em;">Contactez-moi </a>
							</div>
						</div>

						<div class="row">
							<div class="education padd-15">
								<h3 class="title">Éducation</h3>
								<div class="row">
									<div class="timeline-box padd-15">
										<div class="timeline shadow-dark">
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2020 - 2021
													</h3>
													<h4 class="timeline-title">Brevet d'étude du Premier Cycle (BEPC)</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2023 - 2024
													</h3>
													<h4 class="timeline-title">Diplôme de Technicien (DT)</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2025 - 2026
													</h3>
													<h4 class="timeline-title">2èm Année de Licence en SIL</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="experience padd-15">
								<h3 class="title">Experience</h3>
								<div class="row">
									<div class="timeline-box padd-15">
										<div class="timeline shadow-dark">
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2021 - 2022
													</h3>
													<h4 class="timeline-title">Stage Académique à Wasangari L@bs</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2022 - 2023
													</h3>
													<h4 class="timeline-title">Satge Académique à Light Innovation</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
											<!-- ==== timeline-item ==== -->
											<div class="timeline-item">
												<div>
													<div class="circle-dot"></div>
													<h3 class="timeline-date">
														<i class="ti-calendar"></i> 2023 - 2024
													</h3>
													<h4 class="timeline-title">Stage Professionnel à Wasangari L@bs</h4>
													<p class="timeline-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
														Quo debitis harum dolorem blanditiis vero, repellendus praesentium?
														Facilis quisquam perferendis beatae amet suscipit, fuga ullam quam?</p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- ===== About Section End =====-->
		<!-- ===== Services Section Start =====-->
			<section class="service section" id="services">
				<div class="container">
					<div class="row">
						<div class="section-title padd-15">
							<h2>Servicces</h2>
						</div>
					</div>
					<div class="row">
						<!-- ===== Service item Start ===== -->
							<div class="service-item padd-15">
								<div class="service-item-inner">
									<div class="icon">
										<i class="ti-wallet"></i>
									</div>
									<h4>Programmation Web</h4>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
								</div>
							</div>
						<!-- ===== Service item Start ===== -->
						<!-- ===== Service item Start ===== -->
						<div class="service-item padd-15">
							<div class="service-item-inner">
								<div class="icon">
									<i class="ti-mobile"></i>
								</div>
								<h4>Programmation Mobile</h4>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
							</div>
						</div>
						<!-- ===== Service item Start ===== -->
						<!-- ===== Service item Start ===== -->
						<div class="service-item padd-15">
							<div class="service-item-inner">
								<div class="icon">
									<i class="ti-palette"></i>
								</div>
								<h4>Web Design</h4>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
							</div>
						</div>
						<!-- ===== Service item Start ===== -->
					</div>

					<div class="row">
						<!-- ===== Service item Start ===== -->
							<div class="service-item padd-15">
								<div class="service-item-inner">
									<div class="icon">
										<i class="ti-mobile"></i>
									</div>
									<h4>Création des affiches</h4>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
								</div>
							</div>
						<!-- ===== Service item Start ===== -->
						<!-- ===== Service item Start ===== -->
						<div class="service-item padd-15">
							<div class="service-item-inner">
								<div class="icon">
									<i class="ti-mobile"></i>
								</div>
								<h4>Création des logo</h4>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
							</div>
						</div>
						<!-- ===== Service item Start ===== -->
						<!-- ===== Service item Start ===== -->
						<div class="service-item padd-15">
							<div class="service-item-inner">
								<div class="icon">
									<i class="ti-palette"></i>
								</div>
								<h4>Conception des BDD</h4>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure velit quibusdam quos.</p>
							</div>
						</div>
						<!-- ===== Service item Start ===== -->
					</div>

				</div>
			</section>
		<!-- ===== Services Section End =====-->
		<!-- ===== Portfolio Section Start =====-->
		<section class="portfolio section" id="projets">
			<div class="container">
				<div class="row">
					<div class="section-title padd-15">
						<h2>Projets</h2>
					</div>
				</div>
				<div class="row">
					<div class="portfolio-heading padd-15">
						<h2>Mes projets </h2>
					</div>
				</div>
				<div class="row">
					<!-- ===== portfolio item Start ===== -->
						<div class="portfolio-item padd-15">
							<div class="portfolio-item-inner shadow-dark">
								<div class="portfolio-img">
									<img src="./images/autre affiche.png" alt="">
								</div>
							</div>
						</div>
					<!-- ===== portfolio item End ===== -->
					<!-- ===== portfolio item Start ===== -->
					<div class="portfolio-item padd-15">
						<div class="portfolio-item-inner shadow-dark">
							<div class="portfolio-img">
								<img src="./images/autre affiche.png" alt="">
							</div>
						</div>
					</div>
					<!-- ===== portfolio item End ===== -->
					<!-- ===== portfolio item Start ===== -->
					<div class="portfolio-item padd-15">
						<div class="portfolio-item-inner shadow-dark">
							<div class="portfolio-img">
								<img src="./images/autre affiche.png" alt="">
							</div>
						</div>
					</div>
					<!-- ===== portfolio item End ===== -->
					<!-- ===== portfolio item Start ===== -->
					<div class="portfolio-item padd-15">
						<div class="portfolio-item-inner shadow-dark">
							<div class="portfolio-img">
								<img src="./images/autre affiche.png" alt="">
							</div>
						</div>
					</div>
					<!-- ===== portfolio item End ===== -->
					<!-- ===== portfolio item Start ===== -->
					<div class="portfolio-item padd-15">
						<div class="portfolio-item-inner shadow-dark">
							<div class="portfolio-img">
								<img src="./images/autre affiche.png" alt="">
							</div>
						</div>
					</div>
					<!-- ===== portfolio item End ===== -->
					<!-- ===== portfolio item Start ===== -->
					<div class="portfolio-item padd-15">
						<div class="portfolio-item-inner shadow-dark">
							<div class="portfolio-img">
								<img src="./images/autre affiche.png" alt="">
							</div>
						</div>
					</div>
					<!-- ===== portfolio item End ===== -->
				</div>
			</div>
		</section>
		<!-- ===== Portfolio Section End =====-->
		<!-- ===== Contact Section Start =====-->
		<section class="contact section" id="contact">
			<div class="container">
				<div class="row">
					<div class="section-title padd-15">
						<h2>Contact</h2>
					</div>
				</div>
				<h3 class="contact-title padd-15"> Avez-vous des questions ?</h3>
				<h4 class="contact-sub-title padd-15">JE SUIS À VOTRE SERVICE</h4>
				<div class="row">
					<!-- ===== Contact info item Start ===== -->
						<div class="contact-info-item padd-15">
							<div class="icon"><i class="ti-mobile"></i></div>
							<h4>Contactez-moi sur</h4>
							<p>+ 229 63 69 28 71</p>
						</div>
					<!-- ===== Contact info item End ===== -->
					<!-- ===== Contact info item Start ===== -->
					<div class="contact-info-item padd-15">
						<div class="icon"><i class="ti-envelope"></i></div>
						<h4>Email</h4>
						<p>huguesjordankoudahoua@gmail.com</p>
					</div>
					<!-- ===== Contact info item End ===== -->
					<!-- ===== Contact info item Start ===== -->
					<div class="contact-info-item padd-15">
						<div class="icon"><i class="ti-marker"></i></div>
						<h4>Office</h4>
						<p>Hugues</p>
					</div>
					<!-- ===== Contact info item End ===== -->
					<!-- ===== Contact info item Start ===== -->
					<div class="contact-info-item padd-15">
						<div class="icon"><i class="ti-home"></i></div>
						<h4>Site Web</h4>
						<p>www.domaine.com</p>
					</div>
					<!-- ===== Contact info item End ===== -->
				</div>
				<h3 class="contact-title padd-15">Envoyez-moi un email</h3>
				<h4 class="contact-sub-title padd-15">I'M VERY RESPONSIVE TO MESSAGES</h4>
				<!-- ===== Contact Form ===== -->
				<form action="" method="post">
					<div class="row">
						<div class="contact-form padd-15">
							<div class="row">
								<div class="form-item col-6 padd-15">
									<div class="form-group">
										<input type="text" name="nom" class="form-control" placeholder="Nom :" required>
									</div>
								</div>
								<div class="form-item col-6 padd-15">
									<div class="form-group">
										<input type="email" name="email" class="form-control" placeholder="Email :" required>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-item col-12 padd-15">
									<div class="form-group">
										<input type="text" name="objet" class="form-control" placeholder="Sujet :" required>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-item col-12 padd-15">
									<div class="form-group">
										<textarea name="message" class="textarea" id="" cols="30" rows="10" placeholder="Message :" required></textarea>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-item col-12 padd-15">
									<button type="submit" name="envoie" class="btn">Envoyez</button>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</section>
		<!-- ===== Contact Section End =====-->
		<!-- ===== Footer start =====-->
		<div class="footer">
			<p>Copyright 2025 | Tous Droit Réservés | JORDAN</p>
		</div>
		<!-- ===== Footer End =====-->
		</div>
		<!-- ===== Main Content End =====-->
	</div>
	<!-- ===== Main Container End =====-->
	
	<!-- Flèche -->

    <a href="#" id="scrollToTop" class="scroll-to-top"><p>↑</p></a>

	<!-- ===== Js Files =====-->
	<script src="js/script.js"></script>
	<script src="js/cercle1.js"></script>
	<script src="js/cercle2.js"></script>
	<script src="js/cercle3.js"></script>
	<script src="js/cercle4.js"></script>
	<script src="js/fleche.js"></script>
</body>
</html>