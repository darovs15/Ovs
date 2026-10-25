<?php
session_start();
if(!isset($_SESSION['name'])) {
  echo("<h2>Вы не вошли в аккаунт! <br /> Через 3 секунды вы будете перенаправлены на страницу логина</h2> <br />");
  echo("<a href='login.html'>Войти в аккаунт</a>");
  echo("<meta http-equiv='refresh' content='3; url=login.html'></meta>");
  die();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счет за услуги</title>
    <style>
        td, th {
            border: 1px solid white;
            text-align: center;
            padding: 5px;
            background-color: #ebafd7;
        }
        td {
            background-color: #dadada;
        }

        .filters {
            margin-block: 10px;
        }
        th {
            cursor: pointer;
        }

        th:hover {
            background: #689cfc;
        }

        th.asc, th.desc {
            background: #fcf268;
        }

        th.asc::after {
            content: ' ↑';
        }

        th.desc::after {
            content: ' ↓';
        }
    </style>
    <script>

        let sort = 'operation_date';
        let dir = 'DESC';

        let page = 1;

        let isLastPage = false;

        function sortBy(column) {
            if (sort === column) {
                if (dir == 'ASC') {
                    dir = 'DESC';
                }
                else {
                    dir = 'ASC';
                }
            }
            else {
                sort = column;
                dir = 'ASC';
            }
            showSort();
            loadData();
        }

        function showSort() {
            const headers = document.querySelectorAll('th');
            console.log(headers);
            headers.forEach((th) => {
                th.classList = [];
            });

            const curHeader = document.getElementById("header_" + sort);
            if(dir === 'ASC') {
                curHeader.className = 'asc'
            }
            else {
                curHeader.className = 'desc'
            }

        }

        function updateButtons() {
            document.getElementById('prev').disabled = (page <= 1);
            document.getElementById('next').disabled = isLastPage;
        }

        function prevPage() {
            if (page <= 1) {
                return;
            }
            page = page - 1;
            isLastPage = false;
            loadData();
        }

        function nextPage() {
            if (isLastPage) {
                return;
            }
            page = page + 1;
            loadData()
        }

        function showPages() {
            document.getElementById('page-info').textContent = `Страница ${page}`;
            updateButtons();
        }


        function loadData() {
            document.getElementById("calcs").innerHTML = '<tr><td colspan="5">Загрузка...</td></tr>';

            const date_from = document.getElementById('date_from').value;
            const date_to = document.getElementById('date_to').value;
            const z_min = document.getElementById('z_min').value;
            const z_max = document.getElementById('z_max').value;

            const params = new URLSearchParams({
                date_from: date_from,
                date_to: date_to,
                z_min: z_min,
                z_max: z_max,
                sort: sort,
                dir: dir,
                page: page,
            })

            fetch('api/invoice_service.php?' + params.toString())
            .then((response) => {
                if (response.status === 401) {
                    window.location.href = "login.html";
                }
                else if (response.status === 200) {
                    return response.json();
                }
                else {
                    throw new Error(`Ошибка ${response.status}: ${response.statusText}`);
                }
            })
            .then((calcs) => {
                showCalcs(calcs);
            })
            .catch((error) => {
                console.log(error);
            })

        }

        function showCalcs(calcs){
            if(calcs.length === 0) {
                document.getElementById("calcs").innerHTML = '<tr><td colspan="5">Ничего не найдено</td></tr>';

                if (page > 1) {
                    page = page - 1;
                    loadData();
                }
                isLastPage = true;
            }
            else {
                const html = calcs.map((row) => `<tr>
                <td>${row.operation_date}</td>
                <td>${row.X}</td>
                <td>${row.Y}</td>
                <td>${row.operation}</td>
                <td>${row.Z}</td>
                </tr>`).join('');
                document.getElementById("calcs").innerHTML = html;

                isLastPage = false;
            }
            showPages();
        }

        function resetFilter() {
            document.getElementById('date_from').value = '';
            document.getElementById('date_to').value = '';
            document.getElementById('z_min').value = '';
            document.getElementById('z_max').value = ''; 

            loadData();
        }

        window.onload = loadData;

// function loadData() {
            //ожидание ответа
        //     document.getElementById("calcs").innerHTML = '<tr><td colspan="5">Загрузка...</td></tr>';

        //     const date_from = document.getElementById('date_from').value;
        //     const date_to = document.getElementById('date_to').value;
        //     const z_min = document.getElementById('z_min').value;
        //     const z_max = document.getElementById('z_max').value;

        //     const params = new URLSearchParams({
        //         date_from: date_from,
        //         date_to: date_to,
        //         z_min: z_min,
        //         z_max: z_max
        //     })

        //     //запрашиваем данные

        //     const xhr = new XMLHttpRequest();
        //     xhr.open('GET', 'api/invoice_service.php?' + params.toString(), true);
        //     xhr.onload = function () {
        //         if (xhr.status === 401) {
        //             window.location.href = "login.html";
        //         }
        //         else if (xhr.status === 200) {
        //             const calcs = JSON.parse(xhr.responseText);
        //             showCalcs(calcs);
        //         }
        //         else {
        //             alert(`Ошибка ${xhr.status}: ${xhr.responseText}`)
        //         }
        //     }
        //     xhr.send(); 
        // }

    </script>
</head>
<body>
    <h1>За прошедший период вы совершили следующие операции</h1>

    <div class="filters">
        <h3>Фильтры</h3>

        <label>C: </label>
        <input type="date" id="date_from"/>
        <label>По: </label>
        <input type="date" id="date_to" />

        <label>Результат не меньше: </label>                            
        <input type="number" id="z_min" />                              
        <label>Результат не больше: </label>                            
        <input type="number" id="z_max" /> 

        <button onclick="loadData()">Применить</button>
        <button onclick="resetFilter()">Сбросить</button>
    </div>

    <div class="pages">
        <button id="prev" onclick="prevPage()">Назад</button>
        <span id="page-info">Страница 1</span>
        <button id="next" onclick="nextPage()">Вперед</button>
    </div>

    <table>
        <thead>
            <tr>
                <th id="header_operation_date" onclick="sortBy('operation_date')">Время</th>
                <th id="header_x" onclick="sortBy('x')">x</th>
                <th id="header_y" onclick="sortBy('y')">y</th>
                <th id="header_operation" onclick="sortBy('operation')">Операция</th>
                <th id="header_z" onclick="sortBy('z')">Результат</th>
            </tr>
        </thead>
        <tbody id="calcs">
            <tr>
                <td colspan="5">Загрузка...</td>
            </tr>
        </tbody>
    </table>
</body>
</html>