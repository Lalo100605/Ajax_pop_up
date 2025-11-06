<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Galería de Videos</title>
  <style>
    body { font-family: Arial, sans-serif; text-align: center; }

    .galeria {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 25px;
    }

    .video-item img {
      width: 400px;
      cursor: pointer;
      border-radius: 8px;
      transition: transform .2s;
    }

    .video-item img:hover {
      transform: scale(1.05);
    }

    /* POPUP */
    #popup {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.7);
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    #popup iframe {
      width: 560px;
      height: 315px;
    }

    #cerrar {
      margin-top: 15px;
      background: red;
      color: white;
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <h2>Galería de Videos</h2>

  <!-- Miniaturas -->
  <div class="galeria">
    <div class="video-item" data-id="1"><img src="https://img.youtube.com/vi/2DnxjpdJi5E/0.jpg"></div>
    <div class="video-item" data-id="2"><img src="https://img.youtube.com/vi/1Z7mIKGzowQ/0.jpg"></div>
    <div class="video-item" data-id="3"><img src="https://img.youtube.com/vi/vovkzbtYBC8/0.jpg"></div>
  </div>

  <!-- Búsqueda -->
  <div style="margin-top: 30px;">
    <label for="idVideo">ID del video (1 a 3): </label>
    <input type="number" id="idVideo" min="1" max="3">
    <button id="btnBuscar">Buscar</button>
  </div>

  <!-- POPUP -->
  <div id="popup">
    <div id="respuesta"></div>
    <button id="cerrar">Cerrar</button>
  </div>

  <script>
    // Mostrar popup
    function abrir(html) {
      document.getElementById("respuesta").innerHTML = html;
      document.getElementById("popup").style.display = "flex";
    }

    // Cerrar popup
    document.getElementById("cerrar").onclick = function() {
      document.getElementById("popup").style.display = "none";
      document.getElementById("respuesta").innerHTML = "";
    };

    // AJAX
    function pedirVideo(id) {
      const xhr = new XMLHttpRequest();
      xhr.open('GET', 'videos.php?id=' + encodeURIComponent(id), true);
      xhr.onload = function() {
        if (xhr.status === 200) abrir(xhr.responseText);
      };
      xhr.send();
    }

    document.getElementById('btnBuscar').addEventListener('click', function() {
      const id = document.getElementById('idVideo').value.trim();
      if (id === '') return alert('Ingresa un ID');
      pedirVideo(id);
    });

    document.querySelectorAll('.video-item').forEach(item => {
      item.onclick = () => pedirVideo(item.dataset.id);
    });
  </script>

</body>
</html>
