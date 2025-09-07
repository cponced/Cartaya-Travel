<script>
    function showTab(tabIndex) {
        // Oculta todos los contenidos de las pestañas
        var tabs = document.getElementsByClassName('custom-tab-content');
        for (var i = 0; i < tabs.length; i++) {
            tabs[i].classList.remove('active');
        }
        // Muestra el contenido de la pestaña seleccionada
        document.getElementById('custom-tab' + tabIndex).classList.add('active');
    }
</script>

<div class="custom-tab-buttons">
    <button class="custom-tab-button" onclick="showTab(1)"><i class="fa-solid fa-hotel"></i> Buscar Hoteles</button>
    <button class="custom-tab-button" onclick="showTab(2)"><i class="fa-solid fa-plane"></i> Buscar Vuelos</button>

</div>

<div id="custom-tab1" class="custom-tab-content active"> <!-- Seccion 1, donde se muestra las imagenes y el formulario Buscar Hotel -->
    <?php include('views/modulos/cabecera/carrusel1hotel.php')?>
</div>

<div id="custom-tab2" class="custom-tab-content"> <!-- Seccion 2, donde se muestra las imagenes y el formulario Buscar Vuelo -->
    <?php include('views/modulos/cabecera/carrusel2vuelo.php')?>
</div>

<div class="row mobile-tabs custom-tab-buttons mt-3">
            <button class="custom-tab-button w-100" onclick="showTab(1)"><i class="fa-solid fa-hotel"></i> Buscar Hoteles</button>
            <button class="custom-tab-button w-100" onclick="showTab(2)"><i class="fa-solid fa-plane"></i> Buscar Vuelos</button>
</div>


