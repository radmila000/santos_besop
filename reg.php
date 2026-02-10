<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Сантос</title>
    <link rel="stylesheet" href="assets/css/reg.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <style>
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container">
            <header>
                <div class="nav_menu container">
                    <div class="logo">
                        <div class="logo_img">
                            <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
                        </div>
                        <div class="prof_korz">
                            <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt=""></a>
                            <a href="cart.php"><img src="assets/img/icon/korzina.png" alt=""></a>
                        </div>
                    </div>

                    <div class="desktop-nav">
                        <nav>
                            <a href="index.php">Главная</a>
                            <a href="catalog.php">Меню</a>
                            <a href="dostavka.php">Доставка</a>
                        </nav>
                        <div class="tel">
                            <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                        </div>
                    </div>

                    <input type="checkbox" id="burger">
                    <label for="burger"></label>
                    <div class="menu_nav">
                        <nav>
                            <a href="index.php">Главная</a>
                            <a href="catalog.php">Меню</a>
                            <a href="dostavka.php">Доставка</a>
                        </nav>
                        <div class="tel">
                            <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                            <div class="sleva">
                                <p> г. Казань ул. Космонавтов 100</p>
                            </div>
                            <div class="sprava">
                                <a href="mailto:hehehe@gmail.com">hehehe@gmail.com</a>
                                <br>
                                <div class="soc_seti">
                                    <img src="assets/img/icon/vk.png" alt="">
                                    <img src="assets/img/icon/tg.png" alt="">
                                    <img src="assets/img/icon/email.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
        </div>
    </div>

    <div class="vhod container">
        <div class="zag">
            <h2>РЕГИСТРАЦИЯ</h2>
            <a href="avtoriz.php">вход</a>
        </div>

        <div id="messageContainer"></div>

        <form id="registerForm" method="POST">
            <?php echo CSRF::getTokenField('register'); ?>
            <input type="hidden" name="action" value="register">

            <label>Email:</label>
            <input type="email" name="email" placeholder="Введите Email" required>

            <label>Имя:</label>
            <input type="text" name="name" placeholder="Введите имя" required>

            <label>Телефон:</label>
            <input type="tel" name="phone" placeholder="Введите телефон">

            <label>Пароль</label>
            <input type="password" name="password" placeholder="Введите пароль" required
                minlength="8"
                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$"
                oninput="checkPasswordStrength(this.value)"
                title="Пароль должен содержать: минимум 8 символов, заглавные и строчные буквы, цифры">

            <div id="passwordStrength" style="margin: 10px 0; padding: 10px; border-radius: 5px; display: none;">
                <div style="height: 5px; background: #eee; border-radius: 3px; overflow: hidden;">
                    <div id="strengthBar" style="height: 100%; width: 0%; transition: width 0.3s;"></div>
                </div>
                <div id="strengthText" style="font-size: 12px; margin-top: 5px;"></div>
                <div id="passwordRequirements" style="font-size: 11px; color: #666; margin-top: 5px;">
                    <div>✓ Минимум 8 символов</div>
                    <div>✓ Заглавные буквы (A-Z)</div>
                    <div>✓ Строчные буквы (a-z)</div>
                    <div>✓ Цифры (0-9)</div>
                    <div>✓ Спецсимволы (!@#$%)</div>
                </div>
            </div>

            <label>Повторите пароль</label>
            <input type="password" name="password_confirm" placeholder="Введите пароль" required
                minlength="8"
                oninput="checkPasswordMatch()">

            <div id="passwordMatch" style="font-size: 12px; margin: 5px 0;"></div>

            <div class="btn_banner1">
                <button type="submit">Зарегистрироваться</button>
            </div>
        </form>
    </div>

    <div class="container">
        <footer>
            <div class="foot_nav_menu">
                <div class="foot_logo">
                    <div class="foot_logo_img">
                        <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
                    </div>
                    <div class="foot_prof_korz">
                        <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt=""></a>
                        <a href="cart.php"><img src="assets/img/icon/korzina.png" alt=""></a>
                    </div>
                </div>
                <nav>
                    <a href="index.php">Главная</a>
                    <a href="catalog.php">Меню</a>
                    <a href="dostavka.php">Доставка</a>
                </nav>
                <div class="foot_tel">
                    <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                </div>
            </div>
            <div class="footer_second">
                <div class="sleva">
                    <p>Пн-пт: 9:00-22:00
                    <p> г. Казань ул. Космонавтов 100</p>
                    <span>
                        <p> ©2025 Сантос. Все права защищены. Политика конфиденциальности</p>
                    </span>
                </div>
                <div class="sprava">
                    <a href="mailto:hehehe@gmail.com">hehehe@gmail.com</a>
                    <br>
                    <div class="soc_seti">
                        <img src="assets/img/icon/vk.png" alt="">
                        <img src="assets/img/icon/tg.png" alt="">
                        <img src="assets/img/icon/email.png" alt="">
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const csrfToken = '<?php echo CSRF::getTokenForJS("register"); ?>';

            const formData = new FormData(this);
            const messageContainer = document.getElementById('messageContainer');

            fetch('auth.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        messageContainer.innerHTML = '<div class="message success">' + data.message + '</div>';
                        setTimeout(() => {
                            window.location.href = data.redirect || 'index.php';
                        }, 1000);
                    } else {
                        messageContainer.innerHTML = '<div class="message error">' + data.message + '</div>';
                    }
                })
                .catch(error => {
                    messageContainer.innerHTML = '<div class="message error">Ошибка: ' + error + '</div>';
                });
        });
    </script>
</body>

</html>