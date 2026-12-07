(function(){
  var id = localStorage.getItem('uid') || Math.random().toString(36).slice(2);
  localStorage.setItem('uid', id);
  function ping(){
    fetch('/online.php?id='+id).then(function(r){return r.json()})
      .then(function(d){document.getElementById('online-count').textContent=d.online});
  }
  ping(); setInterval(ping, 15000);
})();