
var params;

$(document).ready(function() {
    params="true";
    function updateStats() {
        $.ajax({
            url: `https://test/api.php?ajax=${params}`,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                document.querySelector('.items-container').innerHTML=data.map(elem=>`<div>
          <div class="card" style="width: 18rem">
            <img
              src="${elem.imgurl}"
              class="card-img-top"
              alt="..."
            />
            <div class="card-body">
              <h5 class="card-title">${elem.name}</h5>
              <br />
              <a href="./itempage.php?id=${elem.id}&author=${elem.author}&name=${elem.name}&desc=${elem.description}&img=${elem.imgurl}" class="btn btn-primary">Подробнее</a>
            </div>
          </div>
        </div>`).join('')
                console.log(data)
            }
        });
    }
    // Обновляем каждые 3 секунды
    setInterval(updateStats, 3000);
    updateStats(); // Первоначальная загрузка
});

document.querySelector(".search").addEventListener('change', (e) => {
    params=e.target.value;
    $.ajax({
        url:`https://test/api.php?ajax=${params}`,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            document.querySelector('.items-container').innerHTML=data.map(elem=>`<div>
          <div class="card" style="width: 18rem">
            <img
              src="${elem.imgurl}"
              class="card-img-top"
              alt="..."
            />
            <div class="card-body">
              <h5 class="card-title">${elem.name}</h5>
              <br />
              <a href="./itempage.php?id=${elem.id}&author=${elem.author}&name=${elem.name}&desc=${elem.description}&img=${elem.imgurl}" class="btn btn-primary">Подробнее</a>
            </div>
          </div>
        </div>`).join('')
            console.log(data)
        }
    });
})
