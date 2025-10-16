<?php
include "ajax.php";
$list = getItems();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="stylesheet" href="./navbar.css" />
    <title>Каталог</title>
    <link rel="icon" href="./assets/favicon.ico" />
    <link rel="stylesheet" href="./footer.css" />
    <link rel="stylesheet" href="./list.css" />
    <meta charset="utf-8" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="./script.js" defer></script>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css?family=Inter"
      rel="stylesheet"
    />
  </head>
  <body>
    <nav class="nav">
      <div class="logo">
        <img src="./assets/logo.svg" alt="лого" />
        <p>ART GALLERY</p>
      </div>
      <ul class="nav-links">
        <li><a href="./weblab/main.html">ГЛАВНАЯ</a></li>
        <li><a href="./list.php">КАТАЛОГ</a></li>
        <li><a href="./weblab/zakaz.html">ЗАКАЗАТЬ</a></li>
      </ul>
    </nav>
    <div class="main">
      <input  class="search"/>
      <div class="items-container">
        <?php foreach ($list as $item): ?>
          <?php echo '<div>
          <div class="card" style="width: 18rem">
            <img
              src="' . $item["imgurl"] . '"
              class="card-img-top"
              alt="..."
            />
            <div class="card-body">
              <h5 class="card-title">' . $item["name"] . '</h5>
              <br />
              <a href="./itempage.php?id='. $item["id"] .'&author='. $item["author"] .'&name='. $item["name"] .'&desc='. $item["description"] .'&img='. $item["imgurl"] .'" class="btn btn-primary">Подробнее</a>
            </div>
          </div>
        </div>'; ?>
        <?php endforeach; ?>
      </div>
      <div class="pagination">
        <nav aria-label="Page navigation example">
          <ul class="pagination">
            <li class="page-item">
              <a class="page-link" href="itempage.php" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
              </a>
            </li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
              <a class="page-link" href="#" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
    <footer class="footer">
      <div class="footer-logo">
        <img src="./assets/logo.svg" alt="лого" />
        <p>ART GALLERY</p>
      </div>
      <ul class="distr">
        <li>
          <p class="sub-to-distr">Подписаться на рассылку</p>
        </li>
        <li>
          <div class="mb-3">
            <input
              type="email"
              class="form-control"
              id="exampleInputEmail1"
              aria-describedby="emailHelp"
              placeholder="Email"
            />
          </div>
        </li>
      </ul>
      <ul class="contacts">
        <li><p>Контакты</p></li>
        <li><a href="https://vk.com/" target="_blank">Вконтакте</a></li>
        <li>
          <a href="https://web.telegram.org/a/" target="_blank">Телеграм</a>
        </li>
      </ul>
    </footer>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
<?php


?>