<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">

	<title>Kuliner Rempoa</title>
	<link rel="icon" type="image/x-icon" href="<?=base_url()?>assets/web/images/favicon.ico">

	<meta name="keywords" content="">
	<meta name="description" content="">
    <meta name="author" content="templatemo">
    <!-- 
    Pizza Template
    http://www.templatemo.com/preview/templatemo_459_pizza
    -->
    
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- bootstrap -->
	<link rel="stylesheet" href="<?=base_url()?>assets/web/css/bootstrap.min.css">
	<!-- font-awesome -->
	<link rel="stylesheet" href="<?=base_url()?>assets/web/css/font-awesome.min.css">
	<!-- custom -->
	<link rel="stylesheet" href="<?=base_url()?>assets/web/css/templatemo-style.css">
	<!-- google font -->
	<link href='//fonts.googleapis.com/css?family=Signika:400,300,600,700' rel='stylesheet' type='text/css'>
	<link href='//fonts.googleapis.com/css?family=Chewy' rel='stylesheet' type='text/css'>

</head>
<body id="home" data-spy="scroll" data-target=".navbar-collapse">

	<!-- start navigation -->
	<div class="navbar navbar-default navbar-fixed-top" role="navigation">
		<div class="container">
			<div class="navbar-header">
				<button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
					<span class="icon icon-bar"></span>
					<span class="icon icon-bar"></span>
					<span class="icon icon-bar"></span>
				</button>
				<a href="#home" class="navbar-brand smoothScroll"><strong>KulinerRempoa</strong></a>
			</div>
			<div class="collapse navbar-collapse">
				<ul class="nav navbar-nav navbar-right">
					<li><a href="#home" class="smoothScroll">HOME</a></li>
					<li><a href="#about" class="smoothScroll">ABOUT</a></li>
					<li><a href="#important" class="smoothScroll">MAP</a></li>
					<li><a href="#gallery" class="smoothScroll">GALLERY</a></li>
					<li><a href="#profile" class="smoothScroll">PROFILE</a></li>
					<li><a href="#contact" class="smoothScroll">CONTACT</a></li>
				</ul>
			</div>
		</div>
	</div>
	<!-- end navigation -->

	<!-- start flexslider -->
	<div class="flexslider">
		<ul class="slides">
			<li>
				<img src="<?=base_url()?>assets/web/images/bakso.jpg" alt="Bakso Image">
				<div class="flex-caption">
					<h2 class="slider-title">Kuliner Rempoa</h2>
					<h3 class="slider-subtitle">Temukan Tempat Makan Terbaik di Rempoa</h3>
					<p class="slider-description">15 titik kuliner pilihan di Kelurahan Rempoa, Ciputat Timur, Tangerang Selatan telah kami petakan untuk memudahkan kamu.</p>
				</div>
			</li>
			<li>
				<img src="<?=base_url()?>assets/web/images/coffee.avif" alt="Coffee Image">
				<div class="flex-caption">
					<h2 class="slider-title">Beragam Pilihan Kuliner</h2>
					<h3 class="slider-subtitle">Dari Bakso, Seafood, Soto, hingga Kafe</h3>
					<p class="slider-description">Temukan berbagai kategori kuliner mulai dari makanan berat hingga minuman yang tersebar di wilayah Rempoa.</p>
				</div>
			</li>
		</ul>
	</div>
	<!-- end flexslider -->

	<!-- start about -->
<section id="about" class="templatemo-section templatemo-top-130">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h1 class="text-uppercase">About</h1>
            </div>
            <div class="col-md-6 col-sm-6">
                <h3 class="text-uppercase padding-bottom-10">Kenapa Kuliner Rempoa?</h3>
                <p>Kuliner merupakan kebutuhan sehari-hari yang tidak bisa dipisahkan dari kehidupan masyarakat. Namun, seringkali warga maupun pendatang di sekitar Rempoa kesulitan menemukan informasi lengkap mengenai tempat makan yang tersedia di wilayah tersebut.</p>
                <p>Melalui web ini, kami memetakan 15 titik kuliner di Kelurahan Rempoa, Kecamatan Ciputat Timur, Kota Tangerang Selatan. Informasi yang disajikan meliputi nama tempat, kategori makanan, alamat, jam operasional, dan rating.</p>
                <p>Harapannya, web ini dapat membantu masyarakat menemukan pilihan kuliner yang sesuai dengan kebutuhan mereka secara mudah dan cepat.</p>
            </div>
            <div class="col-md-6 col-sm-6">
                <img src="<?=base_url()?>assets/web/images/kuliner.jpg" class="img-responsive img-bordered img-about" alt="about img">
            </div>
        </div>
    </div>
</section>
<!-- end about -->


	<!-- start map -->
	<section id="important" class="templatemo-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h2 class="text-center text-uppercase">MAP</h2>
				</div>
				<div class="col-md-12">					
					<!-- memangil web  --> 
					<iframe src="<?=base_url()?>/home" width="100%" height="650"></iframe>
				</div>
			</div>
		</div>
	</section>
	<!-- end map -->

	<!-- start gallery kuliner -->
	<section id="gallery" class="templatemo-section templatemo-light-gray-bg">
			<div class="container">
					<div class="row">
							<div class="col-md-12">
									<h2 class="text-center text-uppercase">Gallery</h2>
									<hr>
							</div>

							<!-- Kartu kuliner dimuat di sini -->
							<div id="kuliner-container" class="row"></div>

					</div>
			</div>
	</section>
	<!-- end gallery kuliner -->

	<!-- Modal (satu untuk semua) -->
	<div class="modal fade" id="modal-kuliner" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
					<div class="modal-content">
							<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<h4 class="modal-title" id="modal-nama"></h4>
							</div>
							<div class="modal-body">
									<img id="modal-foto" src="" class="img-responsive" style="margin-bottom:15px; object-fit:cover; width:100%;">
									<p><strong>Kategori:</strong> <span id="modal-kategori"></span></p>
									<p><strong>Alamat:</strong> <span id="modal-alamat"></span></p>
									<p><strong>Menu:</strong> <span id="modal-menu"></span></p>
									<p><strong>Jam Operasional:</strong> <span id="modal-jam"></span></p>
									<p><strong>Hari Operasional:</strong> <span id="modal-hari"></span></p>
									<p><strong>Layanan:</strong> <span id="modal-layanan"></span></p>
									<p><strong>No. Telepon:</strong> <span id="modal-telp"></span></p>
									<p><strong>Rating:</strong> <span id="modal-rating"></span> ⭐</p>
							</div>
					</div>
			</div>
	</div>

	<!-- start gallery -->
	<!-- <section id="gallery" class="templatemo-section templatemo-light-gray-bg">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h2 class="text-center text-uppercase">Gallery</h2>
					<hr>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="gallery-wrapper">
						<img src="<?=base_url()?>assets/web/images/gallery-img1.jpg" class="img-responsive gallery-img" alt="Pizza 1">
						<div class="gallery-des">
							<h3>Curabitur </h3>
							<h5>Cras in ante mattis, elementum nunc sed.</h5>
						</div>
					</div>
				</div>	
				<div class="col-md-4 col-sm-4">
					<div class="gallery-wrapper">
						<img src="<?=base_url()?>assets/web/images/gallery-img2.jpg" class="img-responsive gallery-img" alt="Pizza 2">
						<div class="gallery-des">
							<h3>Lorem ipsum</h3>
							<h5>In ullamcorper gravida enim id pulvinar</h5>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="gallery-wrapper">
						<img src="<?=base_url()?>assets/web/images/gallery-img3.jpg" class="img-responsive gallery-img" alt="Pizza 3">
						<div class="gallery-des">
							<h3>Pellentesque</h3>
							<h5>Maecenas efficitur nisi id sapien</h5>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-sm-6">
					<div class="gallery-wrapper">
						<img src="<?=base_url()?>assets/web/images/gallery-img4.jpg" class="img-responsive gallery-img" alt="Pizza 4">
						<div class="gallery-des">
							<h3>Suspendisse</h3>
							<h5>Mauris sit amet augue sit amet risus</h5>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-sm-6">
					<div class="gallery-wrapper">
						<img src="<?=base_url()?>assets/web/images/gallery-img5.jpg" class="img-responsive gallery-img" alt="Pizza 5">
						<div class="gallery-des">
							<h3>Elementum</h3>
							<h5>Maecenas efficitur nisi id sapien</h5>
						</div>
					</div>
				</div>				
			</div>
		</div>
	</section> -->
	<!-- end gallery -->

	<!-- start profile -->
	<section id="profile" class="templatemo-section">
			<div class="container">
					<div class="row">
							<div class="col-md-12">
									<h2 class="text-center text-uppercase">Our Profile</h2>
									<hr>
							</div>

							<!-- Anggota 1 -->
							<div class="col-md-6 col-sm-6">
									<div class="gallery-wrapper text-center" style="padding: 30px;">
											<img src="<?=base_url()?>assets/web/images/naufal.jpeg" class="img-responsive img-bordered" style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin: 0 auto 15px auto;" alt="Foto Anggota 1">
											<h3>Muhammad Naufal Fuadi</h3>
											<h5>NIM: 11230930000070</h5>
											<p>Program Studi Sistem Informasi</p>
											<p>UIN Syarif Hidayatullah Jakarta</p>
											<ul class="social-icon" style="margin-top:10px;">
                        <li><a href="mailto:naufal.fuadi23@mhs.uinjkt.ac.id" class="fa fa-envelope"></a></li>
                        <li><a href="https://instagram.com/naufal_puadi" target="_blank" class="fa fa-instagram"></a></li>
                        <li><a href="https://github.com/naufalfuadi" target="_blank" class="fa fa-github"></a></li>
                    </ul>
									</div>
							</div>

							<!-- Anggota 2 -->
							<div class="col-md-6 col-sm-6">
									<div class="gallery-wrapper text-center" style="padding: 30px;">
											<img src="<?=base_url()?>assets/web/images/hasina.jpeg" class="img-responsive img-bordered" style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin: 0 auto 15px auto;" alt="Foto Anggota 1">
											<h3>Mahjoba Hasina Wardak</h3>
											<h5>NIM: 11230930000122</h5>
											<p>Program Studi Sistem Informasi</p>
											<p>UIN Syarif Hidayatullah Jakarta</p>
											<ul class="social-icon" style="margin-top:10px;">
                        <li><a href="mailto:hasina.wardak23@mhs.uinjkt.ac.id" class="fa fa-envelope"></a></li>
                        <li><a href="https://instagram.com/whereishasina" target="_blank" class="fa fa-instagram"></a></li>
                        <li><a href="https://github.com/mhwardak18-create" target="_blank" class="fa fa-github"></a></li>
                    </ul>
									</div>
							</div>

					</div>
			</div>
	</section>
	<!-- end profile -->

	<!-- start contact -->
	<section id="contact" class="templatemo-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h2 class="text-uppercase text-center">Contact Us</h2>
					<hr>
				</div>
				<div class="col-md-2"></div>
				<div class="col-md-8">
					<form action="#" method="post" role="form">
						<div class="col-md-6 col-sm-6">
							<input name="name" type="text" class="form-control" id="name" maxlength="60" placeholder="Name">
					    	<input name="email" type="email" class="form-control" id="email" placeholder="Email">
							<input name="message" type="text" class="form-control" id="message" placeholder="Subject">
						</div>
						<div class="col-md-6 col-sm-6">
							<textarea class="form-control" rows="5" placeholder="Message"></textarea>
						</div>
						<div class="col-md-offset-3 col-md-6 col-sm-offset-3 col-sm-6">
							<input name="submit" type="submit" class="form-control" id="submit" value="Send">
						</div>
					</form>
				</div>
				<div class="col-md-2"></div>
				<div class="col-md-4 col-sm-4">
					<h3 class="padding-bottom-10 text-uppercase">Alamat</h3>
					<p><i class="fa fa-map-marker contact-fa"></i> Jl. Ir. H. Djuanda No. 95, Ciputat, Tangerang Selatan, Banten 15412</p>
					<p>
						<i class="fa fa-phone contact-fa"></i> 
						<a href="tel:+62217401925" class="contact-link">+62 (21) 740-1925</a>
					</p>			
					<p><i class="fa fa-envelope-o contact-fa"></i> 
						<a href="mailto:internationaloffice@apps.uinjkt.ac.id" class="contact-link">internationaloffice@apps.uinjkt.ac.id</a>
					</p>
				</div>
				<div class="col-md-4 col-sm-4">
					<h3 class="text-uppercase">Jam Operasional</h3>
					<p><i class="fa fa-clock-o contact-fa"></i> 08.00 - 16.00 WIB</p>
					<p><i class="fa fa-bell-o contact-fa"></i> Senin - Jumat</p>
					<p><i class="fa fa-globe contact-fa"></i>
            <a class="contact-link" href="https://uinjkt.ac.id" target="_blank">uinjkt.ac.id</a>
          </p>
			  </div>
				<div class="col-md-4 col-sm-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.576442922235!2d106.74754!3d-6.29246!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69efe0b640d6a9%3A0x1c901cf4b2a9d6f4!2sUIN%20Syarif%20Hidayatullah%20Jakarta!5e0!3m2!1sid!2sid!4v1" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
			</div>
		</div>
	</section>
	<!-- end contact -->

	<!-- start footer -->
	<footer>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<p>Copyright &copy; 2026 Kuliner Rempoa</p>
				</div>
			</div>
		</div>
	</footer>
	<!-- end footer -->

	<script src="<?=base_url()?>assets/web/js/jquery.js"></script>
	<script src="<?=base_url()?>assets/web/js/bootstrap.min.js"></script>
	<script src="<?=base_url()?>assets/web/js/plugins.js"></script>
	<script src="<?=base_url()?>assets/web/js/smoothscroll.js"></script>
	<script src="<?=base_url()?>assets/web/js/custom.js"></script>
	<script>
		$.getJSON("<?=base_url()?>assets/data-kuliner.geojson", function(data) {
				var features = data.features;
				var foto = "<?=base_url()?>assets/web/images/gallery-img1.jpg";

				$.each(features, function(i, feature) {
						var p = feature.properties;
						var fotoMap = {
							'K01': 'bakmie-gajah-bledug.png',
							'K02': 'seafood-bang-djaloe.jpg',
							'K03': 'soto-tangkar-monek.jpg',
							'K04': 'pempek-seribu.jpg',
							'K05': 'kedai-tetangga.jpg',
							'K06': 'soto-ondel-ondel.jpg',
							'K07': 'putra-minang.jpg',
							'K08': 'waroeng-steak&shake.jpg',
							'K09': 'qarantine-coffee.jpg',
							'K10': 'kebun-jajan.jpg',
							'K11': 'mixue.png',
							'K12': 'kebuli-abuya.jpg',
							'K13': 'bakso-mie-ayam-chef.png',
							'K14': 'bakso-doyok.png',
							'K15': 'bakmie-kerinci.png'
					};

					var foto = "<?=base_url()?>assets/web/images/" + (fotoMap[p.id] || 'gallery-img1.jpg');


						var card = `
								<div class="col-md-4 col-sm-6">
										<div class="gallery-wrapper" style="cursor:pointer;"
												data-toggle="modal" data-target="#modal-kuliner"
												data-nama="${p.nama_kuliner}"
												data-kategori="${p.kategori}"
												data-alamat="${p.alamat}"
												data-menu="${p.menu}"
												data-jam="${p.jam_operasional}"
												data-hari="${p.hari_operasional}"
												data-layanan="${p.layanan}"
												data-telp="${p.no_telepon || '-'}"
												data-rating="${p.rating}"
												data-foto="${foto}">
												<img src="${foto}" class="img-responsive gallery-img" alt="${p.nama_kuliner}">
												<div class="gallery-des">
														<h3>${p.nama_kuliner}</h3>
														<h5>${p.kategori} &nbsp;|&nbsp; ⭐ ${p.rating}</h5>
												</div>
										</div>
								</div>`;

						$('#kuliner-container').append(card);
				});

				// Isi modal saat kartu diklik
				$(document).on('click', '.gallery-wrapper[data-toggle="modal"]', function() {
						$('#modal-nama').text($(this).data('nama'));
						$('#modal-foto').attr('src', $(this).data('foto'));
						$('#modal-kategori').text($(this).data('kategori'));
						$('#modal-alamat').text($(this).data('alamat'));
						$('#modal-menu').text($(this).data('menu'));
						$('#modal-jam').text($(this).data('jam'));
						$('#modal-hari').text($(this).data('hari'));
						$('#modal-layanan').text($(this).data('layanan'));
						$('#modal-telp').text($(this).data('telp'));
						$('#modal-rating').text($(this).data('rating'));
				});
		});
	</script>
	<script>
		$(document).ready(function(){
				$('a.smoothScroll').on('click', function(e){
						e.preventDefault();
						var target = $(this).attr('href');
						$('html, body').animate({
								scrollTop: $(target).offset().top - 70
						}, 500);
				});
		});
	</script>

</body>
</html>