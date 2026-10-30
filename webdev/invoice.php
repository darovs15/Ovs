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
    body {
        font-family: Arial, sans-serif;
        background: #f7f6fb;
        padding: 20px;
        color: #333;
    }

    h1 {
        color: #4527a0;
        display: inline-block;
        position: relative;
        padding-bottom: 8px;
    }

    /* Анимированная линия под заголовком */
    h1::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 3px;
        background: #9575cd;
        border-radius: 2px;
        animation: line 1s ease forwards;
    }

    @keyframes line {
        from { width: 0; }
        to { width: 100%; }
    }

    td, th {
        border: 1px solid white;
        text-align: center;
        padding: 5px;
        background-color: #b39ddb;
        color: #2e2350;
    }
    td {
        background-color: #ede7f6;
        color: #333;
        transition: background-color 0.3s;
    }

    /* Подсветка строки при наведении */
    tbody tr:hover td {
        background-color: #d1c4e9;
    }

    /* Плавное появление строк таблицы */
    tbody tr {
        animation: appear 0.4s ease;
    }

    @keyframes appear {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .filters {
        margin-block: 10px;
        background: #f3e5f5;
        border: 1px solid #b39ddb;
        border-radius: 8px;
        padding: 10px 15px;
        animation: appear 0.6s ease;
    }

    table {
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgba(69, 39, 160, 0.15);
        animation: appear 0.5s ease;
    }

    th {
        cursor: pointer;
    }

    th:hover {
        background: #9575cd;
        color: white;
    }

    th.asc, th.desc {
        background: #ffe082;
        color: #333;
    }

    th.asc::after {
        content: ' ↑';
    }

    th.desc::after {
        content: ' ↓';
    }

    button {
        padding: 4px 10px;
        border: 1px solid #4527a0;
        background: #5e35b1;
        border-radius: 5px;
        cursor: pointer;
        color: white;
    }

    button:hover {
        background: #4527a0;
        transform: scale(1.05);
    }

    button:active {
        transform: scale(0.95);
    }

    .pages {
        margin-top: 10px;
    }

    #total {
        font-size: 18px;
        color: #4527a0;
        animation: appear 0.6s ease;
    }

    /*Анимации*/
    th {
        transition: all 0.3s;
    }

    button {
        transition: background-color 0.3s, transform 0.2s;
    }

    .spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 3px solid #d1c4e9;
        border-top-color: #5e35b1;
        border-radius: 14px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from {transform: rotate(0deg);}
        to {transform: rotate(360deg);}
    }

</style>
    <script>

        let sort = 'operation_date';
        let dir = 'DESC';

        let page = 1;

        let limit = 5;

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
            page = 1;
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

        // function updateButtons() {
        //     document.getElementById('prev').disabled = (page <= 1);
        //     document.getElementById('next').disabled = isLastPage;
        // }

        // function prevPage() {
        //     if (page <= 1) {
        //         return;
        //     }
        //     page = page - 1;
        //     isLastPage = false;
        //     loadData();
        // }

        // function nextPage() {
        //     if (isLastPage) {
        //         return;
        //     }
        //     page = page + 1;
        //     loadData()
        // }

        // function showPages() {

        //     document.getElementById('page-info').textContent = `Страница ${page} из ${totalPages}`;
        //     document.getElementById('prev').disabled = page <= 1;
        //     document.getElementById('next').disabled = page >= totalPages;
        //     updateButtons();
        // }

        function prevPage() {
            page = page - 1;
            loadData();
        }

        function nextPage() {
            page = page + 1;
            loadData()
        }

        function showPages(totalPages) {
            document.getElementById('page-info').textContent = `Страница ${page} из ${totalPages}`;
            document.getElementById('prev').disabled = page <= 1;
            document.getElementById('next').disabled = page >= totalPages;
        }


        function loadData() {
            document.getElementById("calcs").innerHTML = '<tr><td colspan="5"><span class="spinner"></span> Идет загрузка</td></tr>';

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
                limit: limit,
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
            .then((data) => {
                showCalcs(data.calcs);
                showPages(data.totalPages);
                document.getElementById('total').innerHTML = `Всего операций: ${data.total}.<b> К оплате: ${data.sum} руб.</b>`;
            })
            .catch((error) => {
                console.log(error);
            })

        }

        function showCalcs(calcs){
            if(calcs.length === 0) {
                document.getElementById("calcs").innerHTML = '<tr><td colspan="5">Ничего не найдено</td></tr>';
            }
            else {
                const html = calcs.map((row) => `<tr>
                <td>${row.operation_date}</td>
                <td>${row.x}</td>
                <td>${row.y}</td>
                <td>${row.operation}</td>
                <td>${row.z}</td>
                </tr>`).join('');
                document.getElementById("calcs").innerHTML = html;
            }
        }

        function resetFilter() {
            document.getElementById('date_from').value = '';
            document.getElementById('date_to').value = '';
            document.getElementById('z_min').value = '';
            document.getElementById('z_max').value = ''; 
            page = 1;
            loadData();
        }
        function applyFilters(){
            page = 1;
            loadData();
        }

        function changeLimit(){
            limit = document.getElementById('limit').value;
            page = 1;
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

        <button onclick="applyFilters()">Применить</button>
        <button onclick="resetFilter()">Сбросить</button>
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
     <div class="pages">
        <button id="prev" onclick="prevPage()">Назад</button>
        <span id="page-info"></span>
        <button id="next" onclick="nextPage()">Вперед</button>
        <select id="limit" onchange="changeLimit()">
            <option value="5">5 элементов</option>
            <option value="10">10</option>
            <option value="20">20</option>
        </select>
    </div>
    <p id="total"></p>
</body>
</html>