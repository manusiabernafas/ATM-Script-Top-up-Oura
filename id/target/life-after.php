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
                                        <select name="server" id="server" class="form-control">
                                            <option value="">Pilih Server</option>
                                            <option value="MiskaTown">MiskaTown</option>
                                            <option value="SandCastle">SandCastle</option>
                                            <option value="MouthSwamp">MouthSwamp</option>
                                            <option value="RedwoodTown">RedwoodTown</option>
                                            <option value="Obelisk">Obelisk</option>
                                            <option value="FallForest">FallForest</option>
                                            <option value="MountSnow">MountSnow</option>
                                            <option value="NancyCity">NancyCity</option>
                                            <option value="CharlesTown">CharlesTown</option>
                                            <option value="SnowHighlands">SnowHighlands</option>
                                            <option value="Santopany">Santopany</option>
                                            <option value="LevinCity">LevinCity</option>
                                            <option value="NewLand">NewLand</option>
                                            <option value="MileStone">MileStone</option>
                                            <option value="ChaosOutpost">ChaosOutpost</option>
                                            <option value="ChaosCity">ChaosCity</option>
                                            <option value="TwinIslands">TwinIslands</option>
                                            <option value="HopeWall">HopeWall</option>
                                            <option value="IronStride">IronStride</option>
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