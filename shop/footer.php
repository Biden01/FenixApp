    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row px-xl-5 pt-5">
            <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
                <h5 class="text-uppercase mb-4" style="color: #d4af37;">Fenix International</h5>
                <p class="mb-4">Наша миссия — создать условие для всех людей жить здоровую и финансово свободную жизнь</p>
                <p class="mb-2"><i class="fa fa-map-marker-alt mr-3" style="color: #d4af37;"></i>Макатаева 127 Б, г. Алматы</p>
                <p class="mb-2"><i class="fa fa-envelope mr-3" style="color: #d4af37;"></i>info@fenicxint.com</p>
                <p class="mb-0"><i class="fa fa-phone-alt mr-3" style="color: #d4af37;"></i>+7 707 449 5649</p>
                <div class="d-flex mt-4">
                    <a href="#" class="mr-2" style="width: 40px; height: 40px; border: 1px solid rgba(212, 175, 55, 0.3); display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fab fa-whatsapp" style="color: #d4af37;"></i>
                    </a>
                    <a href="#" class="mr-2" style="width: 40px; height: 40px; border: 1px solid rgba(212, 175, 55, 0.3); display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fab fa-instagram" style="color: #d4af37;"></i>
                    </a>
                    <a href="#" style="width: 40px; height: 40px; border: 1px solid rgba(212, 175, 55, 0.3); display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fab fa-facebook-f" style="color: #d4af37;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-md-4 mb-5">
                        <h5 class="text-uppercase mb-4" style="color: #d4af37;">Магазин</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="index.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Главная</a>
                            <a class="text-secondary mb-2" href="shop.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Каталог</a>
                            <a class="text-secondary mb-2" href="cart.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Корзина</a>
                            <a class="text-secondary" href="contact.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Контакты</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-uppercase mb-4" style="color: #d4af37;">Аккаунт</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="../cabinet/login.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Войти</a>
                            <a class="text-secondary mb-2" href="../cabinet/register.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Регистрация</a>
                            <a class="text-secondary mb-2" href="../cabinet/index.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Мой кабинет</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-uppercase mb-4" style="color: #d4af37;">Информация</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="../front/index.html"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>О компании</a>
                            <a class="text-secondary mb-2" href="oferta_web.pdf"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Оферта</a>
                            <a class="text-secondary mb-2" href="cloudpayments.php"><i class="fa fa-angle-right mr-2" style="color: #d4af37;"></i>Способы оплаты</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(212, 175, 55, 0.2) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    © <span>2026</span> <a class="text-primary" href="#" style="color: #d4af37 !important;">Fenix International</a> Все права защищены
                </p>
            </div>
            <div class="col-md-6 px-xl-0 text-center text-md-right">
                <img class="img-fluid" src="img/cloudpayments.png" width="150px" alt="">
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn back-to-top" style="background: linear-gradient(135deg, #d4af37 0%, #f4d03f 50%, #d4af37 100%); color: #0a0a0a; border-radius: 0;"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Fenix Theme Persistence -->
    <script>
    (function() {
      // Apply saved theme on page load
      const savedTheme = localStorage.getItem('fenix-theme');
      if (savedTheme) {
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
      }
    })();

    // Theme toggle function for shop
    function toggleShopTheme() {
      const html = document.documentElement;
      const currentTheme = html.getAttribute('data-bs-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('fenix-theme', newTheme);
    }
    </script>
</body>

</html>
