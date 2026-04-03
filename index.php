<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="includes/logo.ico" type="image/x-icon">
    <title>DegustaWeb | Peça já o seu lanche</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow-x: hidden;
            font-family: system-ui, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        }

        /* ========== CARROSSEL PERFEITAMENTE ENCAIXADO ========== */
        .hero-carousel {
            position: relative;
            width: 100%;
            height: 85vh;
            min-height: 550px;
            max-height: 700px;
            overflow: hidden;
        }

        .carousel-inner-custom {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center 30%;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            z-index: 1;
        }

        .carousel-slide.active {
            opacity: 1;
            z-index: 2;
        }

        /* Overlay escuro para contraste do texto */
        .carousel-slide::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.2) 100%);
            z-index: 1;
        }

        /* CAPTION - TUDO DENTRO, SEM VAZAMENTO */
        .carousel-caption {
            position: absolute;
            top: 50%;
            left: 8%;
            right: auto;
            transform: translateY(-50%);
            text-align: left;
            z-index: 3;
            color: white;
            max-width: 520px;
            width: 90%;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border-left: 5px solid #ffc107;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            padding: 2rem 2rem;
            /* Garantir que nada vaze */
            overflow: hidden;
        }

        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(-40%);
            }
            100% {
                opacity: 1;
                transform: translateY(-50%);
            }
        }

        .carousel-caption h1 {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
            letter-spacing: -0.5px;
            word-break: break-word;
        }

        .carousel-caption .lead {
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .carousel-caption p {
            font-size: 1rem;
            margin-bottom: 1.25rem;
            line-height: 1.5;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        /* GRUPO DE BOTÕES - TOTALMENTE DENTRO DA CAPTION */
        .carousel-caption .btn-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 0.5rem;
        }

        .carousel-caption .btn {
            padding: 0.7rem 1.6rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        /* Responsivo: se não couber, quebra em coluna */
        @media (max-width: 550px) {
            .carousel-caption .btn-wrapper {
                flex-direction: column;
                width: 100%;
            }
            .carousel-caption .btn {
                width: 100%;
                justify-content: center;
                white-space: normal;
            }
        }

        .carousel-caption .btn-primary {
            background-color: #ff8c42;
            border: none;
        }
        .carousel-caption .btn-primary:hover {
            background-color: #e6762c;
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .carousel-caption .btn-outline-light {
            border: 2px solid white;
            background: transparent;
        }
        .carousel-caption .btn-outline-light:hover {
            background: white;
            color: #000;
            transform: scale(1.03);
        }

        /* Controles do carrossel */
        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(6px);
            color: white;
            border: none;
            font-size: 1.8rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            transition: all 0.3s ease;
        }

        .carousel-control:hover {
            background: #ffc107;
            color: #1e3c2c;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-control.prev {
            left: 25px;
        }

        .carousel-control.next {
            right: 25px;
        }

        /* Indicadores (dots) */
        .carousel-indicators {
            position: absolute;
            bottom: 25px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 12px;
            z-index: 15;
        }

        .indicator-dot {
            width: 12px;
            height: 12px;
            background-color: rgba(255,255,255,0.6);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            padding: 0;
        }

        .indicator-dot.active {
            background-color: #ffc107;
            transform: scale(1.3);
            width: 28px;
            border-radius: 20px;
        }

        /* ========== DEMAIS ESTILOS ========== */
        .btn {
            transition: all 0.3s ease-in-out;
            border-radius: 40px;
            font-weight: 600;
        }

        #doces, #salgados, #bebidas {
            background-size: cover;
            background-position: center;
            position: relative;
            height: 380px;
            transition: all 0.5s ease;
            border-radius: 24px;
            overflow: hidden;
        }
        #doces { background-image: url('img/produtos/cakes.jpg'); }
        #salgados { background-image: url('img/produtos/hmb.jpg'); }
        #bebidas { background-image: url('img/produtos/escolha.jpg'); }

        #doces:hover, #salgados:hover, #bebidas:hover {
            filter: brightness(70%);
            transform: scale(1.02);
        }

        .overlay {
            background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
            border-radius: 24px;
        }

        .card {
            transition: all 0.3s;
            border-radius: 28px;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.2);
        }

        .fade {
            opacity: 0;
            transform: translate3d(0, 35px, 0);
            transition: opacity 0.8s ease, transform 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .fade.show {
            opacity: 1;
            transform: translateX(0);
        }

        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #8b5a2b, #4a2a10);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            z-index: 9999;
            transition: opacity 0.6s ease;
        }
        .spinner {
            border: 6px solid rgba(255,215,140,0.4);
            border-top: 6px solid #ffc107;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .hero-carousel {
                height: 70vh;
                min-height: 480px;
            }
            .carousel-caption {
                left: 5%;
                right: 5%;
                width: 90%;
                max-width: 90%;
                padding: 1.3rem 1.2rem;
                top: 50%;
                transform: translateY(-50%);
            }
            .carousel-caption h1 {
                font-size: 2rem;
            }
            .carousel-caption .lead {
                font-size: 1.1rem;
            }
            .carousel-caption p {
                font-size: 0.85rem;
                margin-bottom: 1rem;
            }
            .carousel-caption .btn {
                padding: 0.5rem 1.2rem;
                font-size: 0.85rem;
            }
            .carousel-control {
                width: 38px;
                height: 38px;
                font-size: 1.3rem;
            }
            .carousel-control.prev {
                left: 10px;
            }
            .carousel-control.next {
                right: 10px;
            }
        }

        @media (max-width: 480px) {
            .carousel-caption {
                padding: 1rem;
            }
            .carousel-caption h1 {
                font-size: 1.5rem;
            }
            .carousel-caption .lead {
                font-size: 0.95rem;
            }
            .carousel-caption .btn {
                font-size: 0.8rem;
                padding: 0.45rem 1rem;
            }
        }

        .step-icon video {
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
    <?php include 'includes/config.php'; ?>
    <?php include 'includes/header.php'; ?>
</head>
<body>

<div id="preloader">
    <div class="spinner"></div>
    <p style="letter-spacing: 1px; font-weight: 500;">🍔 Carregando sabores...</p>
</div>

<!-- CARROSSEL COM CAPTION - BOTÕES 100% DENTRO -->
<div class="hero-carousel" id="heroCarousel">
    <div class="carousel-inner-custom">
        <!-- Slide 1 - Principal -->
        <div class="carousel-slide active" style="background-image: url('img/produtos/hmb.jpg'); background-position: center 40%;">
            <div class="carousel-caption">
                <h1 class="lamp">DegustaWeb</h1>
                <div class="lead">Seu lanche favorito, apenas num clique!</div>
                <p>Peça online e retire no horário combinado. Rápido, prático e sem filas.</p>
                <div class="btn-wrapper">
                    <a href="cardapio.php" class="btn btn-primary">🍔 Ver Cardápio</a>
                    <a href="#como-funciona" class="btn btn-outline-light">📌 Como Funciona?</a>
                </div>
            </div>
        </div>
        <!-- Slide 2 - Doces -->
        <div class="carousel-slide" style="background-image: url('img/produtos/cakes.jpg'); background-position: center 50%;">
            <div class="carousel-caption">
                <h1>Delícias Doces</h1>
                <div class="lead">Bolos, docinhos, tortas e muito mais</div>
                <p>Para adoçar seu dia com sabores caseiros e irresistíveis.</p>
                <div class="btn-wrapper">
                    <a href="cardapio.php?categoria=doces" class="btn btn-primary">🍰 Explorar Doces</a>
                </div>
            </div>
        </div>
        <!-- Slide 3 - Bebidas -->
        <div class="carousel-slide" style="background-image: url('img/produtos/escolha.jpg'); background-position: center 45%;">
            <div class="carousel-caption">
                <h1>Sucos & Refrigerantes</h1>
                <div class="lead">Bebidas geladas para acompanhar</div>
                <p>Refresque-se com nossa variedade de sucos naturais e refrigerantes.</p>
                <div class="btn-wrapper">
                    <a href="cardapio.php?categoria=bebidas" class="btn btn-primary">🥤 Ver Bebidas</a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control prev" id="prevSlideBtn"><i class="bi bi-chevron-left"></i></button>
    <button class="carousel-control next" id="nextSlideBtn"><i class="bi bi-chevron-right"></i></button>
    <div class="carousel-indicators" id="carouselDots"></div>
</div>

<!-- COMO FUNCIONA -->
<div id="como-funciona" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold"><i class="bi bi-cup-straw"></i> Como Fazer seu Pedido</h2>
        <p class="text-muted fs-5">É simples, rápido e prático — em 4 passos!</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-3 text-center mb-4">
            <div class="step-icon d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 90px; height: 90px; border-radius: 50%; overflow: hidden; background: #fef3e2; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
                 <video src="gif/choose-animation-gif-download-8610179.mp4" autoplay muted loop playsinline
                 style="width: 100%; height: 100%; object-fit: cover;"></video>
            </div>
            <h5>1️⃣ Escolha</h5>
            <p class="text-muted">Navegue pelo cardápio e escolha seus favoritos</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="step-icon d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 90px; height: 90px; overflow: hidden; border-radius: 50%; background: #fef3e2; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
                 <video src="gif/burger-order-mobile-app-animation-gif-download-6899715.mp4" autoplay muted loop playsinline
                 style="width: 100%; height: 100%; object-fit: cover;"></video>
            </div>
            <h5>2️⃣ Adicione</h5>
            <p class="text-muted">Coloque os itens no carrinho e revise</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="step-icon d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 90px; height: 90px; overflow: hidden; border-radius: 50%; background: #fef3e2; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
                 <video src="gif/food-menu-animation-gif-download-8414076.mp4" autoplay muted loop playsinline
                 style="width: 100%; height: 100%; object-fit: cover;"></video>
            </div>
            <h5>3️⃣ Informe</h5>
            <p class="text-muted">Seu nome, turma e horário de retirada</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="step-icon d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 90px; height: 90px; overflow: hidden; border-radius: 50%; background: #fef3e2; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
                 <video src="gif/food-package-hand-over-animation-gif-download-8414079.mp4" autoplay muted loop playsinline
                 style="width: 100%; height: 100%; object-fit: cover;"></video>
            </div>
            <h5>4️⃣ Retire</h5>
            <p class="text-muted">Apresente-se na lanchonete no horário escolhido</p>
        </div>
    </div>
</div>

<!-- CATEGORIAS EM DESTAQUE -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">🍕 Nossas Categorias</h2>
            <p class="text-muted">Temos opções para todos os gostos, do salgado ao doce</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center position-relative overflow-hidden" id="salgados">
                    <div class="card-body py-5 overlay d-flex flex-column justify-content-center">
                        <h4 class="mt-3 text-white fw-bold">🍔 Salgados</h4>
                        <p class="text-white" style="font-size: 1.2rem;">Sanduíches, hambúrgueres e salgados quentes</p>
                        <a href="cardapio.php?categoria=salgados" class="btn btn-primary mt-2 w-75 align-self-center">Ver Salgados</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center position-relative overflow-hidden" id="doces">
                    <div class="card-body py-5 overlay d-flex flex-column justify-content-center">
                        <h4 class="mt-3 text-white fw-bold">🍰 Doces</h4>
                        <p class="text-white" style="font-size: 1.2rem;">Bolos, docinhos e sobremesas irresistíveis</p>
                        <a href="cardapio.php?categoria=doces" class="btn btn-primary mt-2 w-75 align-self-center">Ver Doces</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center position-relative overflow-hidden" id="bebidas">
                    <div class="card-body py-5 overlay d-flex flex-column justify-content-center">
                        <h4 class="mt-3 text-white fw-bold">🥤 Bebidas</h4>
                        <p class="text-white" style="font-size: 1.2rem;">Sucos, refrigerantes e águas geladas</p>
                        <a href="cardapio.php?categoria=bebidas" class="btn btn-primary mt-2 w-75 align-self-center">Ver Bebidas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- VANTAGENS -->
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold"><i class="bi bi-stars"></i> Por que usar nosso sistema?</h2>
        <p class="text-muted">Benefícios pensados para sua comodidade</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-6 mb-4 item fade">
            <div class="d-flex align-items-start p-3 rounded-4 bg-white shadow-sm">
                <div class="flex-shrink-0 me-3 fs-1 text-warning"><i class="bi bi-lightning-charge-fill"></i></div>
                <div>
                    <h5 class="fw-bold">Rápido e Eficiente</h5>
                    <p class="text-secondary">Faça seu pedido em menos de 2 minutos. Sem filas, sem espera.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4 item fade">
            <div class="d-flex align-items-start p-3 rounded-4 bg-white shadow-sm">
                <div class="flex-shrink-0 me-3 fs-1 text-warning"><i class="bi bi-phone-fill"></i></div>
                <div>
                    <h5 class="fw-bold">No Seu Celular</h5>
                    <p class="text-secondary">Funciona perfeitamente no smartphone. Peça de qualquer lugar.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4 item fade">
            <div class="d-flex align-items-start p-3 rounded-4 bg-white shadow-sm">
                <div class="flex-shrink-0 me-3 fs-1 text-warning"><i class="bi bi-clock-history"></i></div>
                <div>
                    <h5 class="fw-bold">Horário Marcado</h5>
                    <p class="text-secondary">Escolha quando retirar. Seu lanche estará pronto na hora.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4 item fade">
            <div class="d-flex align-items-start p-3 rounded-4 bg-white shadow-sm">
                <div class="flex-shrink-0 me-3 fs-1 text-warning"><i class="bi bi-shield-check"></i></div>
                <div>
                    <h5 class="fw-bold">Totalmente Seguro</h5>
                    <p class="text-secondary">Sistema confiável desenvolvido para a comunidade escolar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CALL TO ACTION -->
<div class="bg-dark text-white py-5" style="background: linear-gradient(135deg, #1e2a1e, #0f1a0f);">
    <div class="container text-center">
        <h3 class="fw-bold mb-3"><i class="bi bi-cart-check-fill"></i> Pronto para fazer seu pedido?</h3>
        <p class="lead mb-4">Mais de 500 pedidos realizados com sucesso! Junte-se a quem já pediu.</p>
        <a href="cardapio.php" class="btn btn-warning btn-lg text-dark fw-bold px-5 py-3 shadow">
            Começar Agora <i class="bi bi-arrow-right-short"></i>
        </a>
    </div>
</div>

<script>
    // Preloader
    window.addEventListener("load", function() {
        const preloader = document.getElementById("preloader");
        if(preloader) {
            setTimeout(() => {
                preloader.style.opacity = "0";
                setTimeout(() => {
                    preloader.style.display = "none";
                }, 600);
            }, 2000);
        }
    });

    // Carrossel automático
    const slides = document.querySelectorAll('.carousel-slide');
    const prevBtn = document.getElementById('prevSlideBtn');
    const nextBtn = document.getElementById('nextSlideBtn');
    const dotsContainer = document.getElementById('carouselDots');
    let currentIndex = 0;
    let autoInterval;

    function createIndicators() {
        dotsContainer.innerHTML = '';
        slides.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.classList.add('indicator-dot');
            if(idx === currentIndex) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(idx));
            dotsContainer.appendChild(dot);
        });
    }

    function updateIndicators() {
        const dots = document.querySelectorAll('.indicator-dot');
        dots.forEach((dot, idx) => {
            if(idx === currentIndex) dot.classList.add('active');
            else dot.classList.remove('active');
        });
    }

    function goToSlide(index) {
        if(index < 0) index = slides.length - 1;
        if(index >= slides.length) index = 0;
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if(i === index) slide.classList.add('active');
        });
        currentIndex = index;
        updateIndicators();
        resetAutoPlay();
    }

    function nextSlide() { goToSlide(currentIndex + 1); }
    function prevSlide() { goToSlide(currentIndex - 1); }

    function startAutoPlay() {
        if(autoInterval) clearInterval(autoInterval);
        autoInterval = setInterval(() => nextSlide(), 6000);
    }

    function resetAutoPlay() {
        if(autoInterval) clearInterval(autoInterval);
        startAutoPlay();
    }

    if(prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetAutoPlay(); });
    if(nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetAutoPlay(); });
    
    if(slides.length) {
        createIndicators();
        startAutoPlay();
    }

    const carouselContainer = document.getElementById('heroCarousel');
    if(carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            if(autoInterval) clearInterval(autoInterval);
        });
        carouselContainer.addEventListener('mouseleave', () => startAutoPlay());
    }

    // Animações fade
    const fadeElements = document.querySelectorAll('.fade');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });
    fadeElements.forEach(el => observer.observe(el));

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if(targetId === "#" || targetId === "") return;
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>