<div class="row">
            <div class="col">
                <div class="card bg-dark shadow">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fa-regular fa-circle-1"></i> Lengkapi Data</h5>
                    </div>
                    <div class="card-body">
                        <div id="userData">
                            <div class="row row-cols row-cols-md">
                                <div class="col-6">
                                    <div class="form-group mt-2">
                                        <label for="Email">Email</label>
                                        <input class="form-control" placeholder=" Email" type="text" name="target" id="target" required="">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mt-2">
                                        <label for="Password (khusus gmail sendiri)">Password</label>
                                        <input class="form-control" placeholder="Password (khusus gmail sendiri)" type="text" name="server" id="server"  required="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <?php if($fetch_games["petunjuk"] == null):?>
                        <?php else:?>
                            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#petunjukModal">Petunjuk</button>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>