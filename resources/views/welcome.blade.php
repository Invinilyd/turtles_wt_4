   <!DOCTYPE html>
   <html lang="ru">
   <head>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Семейство черепах</title>
   </head>
   <body>
     <header>
  <nav class="navbar border-bottom">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="https://i.pinimg.com/1200x/05/41/6a/05416a22d07ebe44bc3df28d33651bdf.jpg"
             alt="Логотип" width="60" height="40" class="navbar-logo me-2 rounded">
        Семейство черепах
      </a>      
      <button id="uploadBtn" class="btn btn-primary" type="button">Загрузить</button>
    </div>
  </nav>
</header>
<main class="container my-4">
  <h1 class="mb-4">Представители семейства</h1>

  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-4 row-cols-xxxl-5 g-4 justify-content-center">

    <!-- 1. Слоновая -->
    <div class="col">
      <div class="card h-100">
        <div class="position-relative">
          <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/4/42/Galapagos_giant_tortoise_Geochelone_elephantopus.jpg/1280px-Galapagos_giant_tortoise_Geochelone_elephantopus.jpg"
               class="card-img-top img-fluid" alt="Слоновая черепаха">
          <span class="badge position-absolute top-0 start-0 m-2">Сухопутная</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Слоновая черепаха</h5>
          <p class="card-text">Крупнейшая из живущих сухопутных черепах, эндемик Галапагосских островов.</p>
          <button type="button" class="btn btn-outline-primary mt-auto"
                  data-bs-toggle="modal" data-bs-target="#turtle1">Подробнее</button>
        </div>
      </div>
    </div>

    <!-- 2. Красноухая -->
    <div class="col">
      <div class="card h-100">
        <div class="position-relative">
          <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/c/ce/Yellow_Bellied_Slider_Basking.jpg/1280px-Yellow_Bellied_Slider_Basking.jpg"
               class="card-img-top img-fluid" alt="Красноухая черепаха">
          <span class="badge position-absolute top-0 start-0 m-2">Пресноводная</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Красноухая черепаха</h5>
          <p class="card-text">Американская пресноводная черепаха, одна из самых популярных домашних.</p>
          <button type="button" class="btn btn-outline-primary mt-auto"
                  data-bs-toggle="modal" data-bs-target="#turtle2">Подробнее</button>
        </div>
      </div>
    </div>

    <!-- 3. Средиземноморская -->
    <div class="col">
      <div class="card h-100">
        <div class="position-relative">
          <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/8/80/Testudo_graeca11.JPG/1280px-Testudo_graeca11.JPG"
               class="card-img-top img-fluid" alt="Средиземноморская черепаха">
          <span class="badge position-absolute top-0 start-0 m-2">Сухопутная</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Средиземноморская черепаха</h5>
          <p class="card-text">Она же греческая или кавказская. Небольшая черепаха с крепким панцирем.</p>
          <button type="button" class="btn btn-outline-primary mt-auto"
                  data-bs-toggle="modal" data-bs-target="#turtle3">Подробнее</button>
        </div>
      </div>
    </div>

    <!-- 4. Кожистая -->
    <div class="col">
      <div class="card h-100">
        <div class="position-relative">
          <img src="https://upload.wikimedia.org/wikipedia/commons/f/fc/Leatherback_sea_turtle_Tinglar%2C_USVI_%285839996547%29.jpg"
               class="card-img-top img-fluid" alt="Кожистая черепаха">
          <span class="badge position-absolute top-0 start-0 m-2">Морская</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Кожистая черепаха</h5>
          <p class="card-text">Самая крупная из современных черепах и единственный вид в своём семействе.</p>
          <button type="button" class="btn btn-outline-primary mt-auto"
                  data-bs-toggle="modal" data-bs-target="#turtle4">Подробнее</button>
        </div>
      </div>
    </div>

    <!-- 5. Гигантская -->
    <div class="col">
      <div class="card h-100">
        <div class="position-relative">
          <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/1/16/Giant_Tortoise.JPG/1280px-Giant_Tortoise.JPG"
               class="card-img-top img-fluid" alt="Гигантская черепаха">
          <span class="badge position-absolute top-0 start-0 m-2">Сухопутная</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Гигантская черепаха</h5>
          <p class="card-text">Сейшельская исполинская черепаха, эндемик острова Альдабра.</p>
          <button type="button" class="btn btn-outline-primary mt-auto"
                  data-bs-toggle="modal" data-bs-target="#turtle5">Подробнее</button>
        </div>
      </div>
    </div>

  </div>
</main>
<!-- Модальные окна -->

<!-- 1. Слоновая -->
<div class="modal fade" id="turtle1" tabindex="-1" aria-labelledby="turtle1-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="turtle1-title">Слоновая черепаха</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/4/42/Galapagos_giant_tortoise_Geochelone_elephantopus.jpg/1280px-Galapagos_giant_tortoise_Geochelone_elephantopus.jpg"
             class="img-fluid rounded mb-3" alt="Слоновая черепаха">
        <p>Слоновая черепаха, или галапагосская черепаха (лат. Chelonoidis niger), — вид сухопутных черепах.
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Эндемик" data-bs-content="Вид, который живёт только в одной ограниченной местности и больше нигде в мире не встречается.">Эндемик</span>
Галапагосских островов, вид, находящийся под угрозой исчезновения. Крупнейшая из живущих в настоящее время сухопутных черепах: особи могут достигать массы более 400 кг и длины более 1,8 метра. При продолжительности жизни в дикой природе более 100 лет галапагосские черепахи являются одними из самых долгоживущих позвоночных.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- 2. Красноухая -->
<div class="modal fade" id="turtle2" tabindex="-1" aria-labelledby="turtle2-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="turtle2-title">Красноухая черепаха</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/c/ce/Yellow_Bellied_Slider_Basking.jpg/1280px-Yellow_Bellied_Slider_Basking.jpg"
             class="img-fluid rounded mb-3" alt="Красноухая черепаха">
        <p>Красноухая черепаха (лат. Trachemys scripta) — вид черепах из семейства американских пресноводных черепах. Состоит из трёх подвидов, широко распространён в США, популярен в качестве домашнего животного, поэтому часто
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Интродукция" data-bs-content="Переселение вида человеком в места, где он раньше не жил. Выпущенные на волю красноухие черепахи вытесняют местные виды.">интродуцируется</span>
и вне
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Ареал" data-bs-content="Область, на которой естественным образом обитает вид.">ареала</span>.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- 3. Средиземноморская -->
<div class="modal fade" id="turtle3" tabindex="-1" aria-labelledby="turtle3-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="turtle3-title">Средиземноморская черепаха</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/8/80/Testudo_graeca11.JPG/1280px-Testudo_graeca11.JPG"
             class="img-fluid rounded mb-3" alt="Средиземноморская черепаха">
        <p>Средиземноморская черепаха, или греческая черепаха, или кавказская черепаха (лат. Testudo graeca) — вид черепах семейства сухопутных черепах. Длина
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Карапакс" data-bs-content="Верхняя, спинная часть панциря черепахи. Нижняя часть называется пластрон.">карапакса</span>
самцов до 38,9 см, а самок — до 31,6 см. Вес взрослых черепах достигает 1,5–3 кг. Хорошо развитый крепкий панцирь, покрывающий всё тело, служит защитой от хищников и прекрасно укрывает его владелицу от перегрева под палящими лучами солнца.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- 4. Кожистая -->
<div class="modal fade" id="turtle4" tabindex="-1" aria-labelledby="turtle4-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="turtle4-title">Кожистая черепаха</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fc/Leatherback_sea_turtle_Tinglar%2C_USVI_%285839996547%29.jpg"
             class="img-fluid rounded mb-3" alt="Кожистая черепаха">
        <p>Кожистая черепаха, или лут (лат. Dermochelys coriacea) — единственный современный вид из семейства
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Почему «кожистая»?" data-bs-content="У неё нет роговых щитков, как у других черепах: панцирь покрыт плотной кожей.">кожистых черепах</span>
(Dermochelyidae). Это самые крупные современные черепахи.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- 5. Гигантская -->
<div class="modal fade" id="turtle5" tabindex="-1" aria-labelledby="turtle5-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="turtle5-title">Гигантская черепаха</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/1/16/Giant_Tortoise.JPG/1280px-Giant_Tortoise.JPG"
             class="img-fluid rounded mb-3" alt="Гигантская черепаха">
        <p>Исполинская черепаха, или сейшельская гигантская черепаха, или гигантская черепаха (лат. Aldabrachelys gigantea) — вид сухопутных черепах. Эндемик острова
<span class="term" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus"
      data-bs-title="Альдабра" data-bs-content="Коралловый атолл в Индийском океане, входит в Сейшельские острова. Объект Всемирного наследия ЮНЕСКО.">Альдабра</span>,
редкий вид. Отдельные гигантские черепахи доживали в неволе до 150 лет.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>
<footer class="container border-top py-3 mt-4 d-flex justify-content-between align-items-center">
  <span>Петрова Рената</span>
  <div class="d-flex gap-2">
  <a href="https://vk.ru/poop3240" class="social-link" target="_blank" aria-label="ВКонтакте">
    <i class="fa-brands fa-vk"></i>
  </a>
  <a href="https://t.me/+pg7V9dgC92tmODhi" class="social-link" target="_blank" aria-label="Telegram">
    <i class="fa-brands fa-telegram"></i>
  </a>
  <a href="https://github.com/Invinilyd" class="social-link" target="_blank" aria-label="GitHub">
    <i class="fa-brands fa-github"></i>
  </a>
</div>
</footer>
<!-- Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="uploadToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <i class="fa-solid fa-spinner loading-icon text-primary me-2"></i>
      <strong class="me-auto">Загрузка</strong>
      <small class="text-muted">только что</small>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Закрыть"></button>
    </div>
    <div class="toast-body">
      На текущий момент этот функционал недоступен.
    </div>
  </div>
</div>
    <script src="{{ mix('js/app.js') }}"></script>
   </body>
   </html>