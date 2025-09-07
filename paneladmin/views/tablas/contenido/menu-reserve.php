<div class="row justify-content-center">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-plane"></i></span>
            <div class="info-box-content">
                <a href="#" class="small-box-footer" onclick="openTab(event, 'flights')"><span class="info-box-text">Reservas de vuelos</span></a>
                <span class="info-box-number"><?= $reservecount['total_vuelos']?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-hotel"></i></span>
            <div class="info-box-content">
                <a href="#" class="small-box-footer" onclick="openTab(event, 'hotels')"><span class="info-box-text">Reserva de hoteles</span></a>
                <span class="info-box-number"><?= $reservecount['total_hoteles'] ?></span>
            </div>
        </div>
    </div>
</div>
