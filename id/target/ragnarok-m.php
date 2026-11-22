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
                                        <label for="User ID">User ID</label>
                                        <input class="form-control" placeholder=" User ID" type="number" name="target" id="target" required="">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mt-2">
                                        <label for="Server">Server</label>
                                        <select name="server" class="form-control">
                                            <option value="">Pilih Server</option>
                                                                <option value="Eternal Love">Eternal Love</option>
                                <option value="Midnight Party">Midnight Party</option>
                                <option value="Memory Of Faith">Memory Of Faith</option>
                                <option value="Memory Of Faith">Valhalla</option>
                                                            </select>
                                        </select>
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