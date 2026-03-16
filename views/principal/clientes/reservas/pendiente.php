<?php include_once 'views/template/header-cliente.php'; ?>

<!-- CONTENEDOR PARA QUE EL SIDEBAR NO CUBRA -->
<div style="margin-left: 260px; padding: 20px;">

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Tus reservas</h4>
            <?php if (!empty($_SESSION['reserva'])) { ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong>Aviso!</strong> Tienes una reserva pendiente
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <img src="<?php echo RUTA_PRINCIPAL . 'assets/img/habitaciones/' . $data['habitacion']['foto'] ?>" class="img-fluid rounded-top" alt="" />
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Habitacion: </strong> <?php echo $data['habitacion']['estilo'] ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Fecha Llegada: </strong> <?php echo fechaPerzo($_SESSION['reserva']['f_llegada']) ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Fecha Salida: </strong> <?php echo fechaPerzo($_SESSION['reserva']['f_salida'])  ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Precio/Noche: </strong> <?php echo $data['habitacion']['precio'] ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Capacidad: </strong> <?php echo $data['habitacion']['capacidad'] ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>N° Habitación: </strong> <?php echo $data['habitacion']['numero'] ?>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <strong>Descripción: </strong> <?php echo $data['habitacion']['descripcion'] ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        PAYPAL
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div id="paypal-button-container"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        MERCADO PAGO
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div id="wallet_container"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong>Aviso!</strong> No tienes ninguna reserva pendiente
                </div>
            <?php } ?>
        </div>
    </div>

</div> <!-- FIN DEL CONTENEDOR CON MARGIN -->

<?php include_once 'views/template/footer-cliente.php' ?>
