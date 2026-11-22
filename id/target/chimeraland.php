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
                                                                <option value="DeathQuay">DeathQuay</option>
                                <option value="CrosRiver">CrosRiver</option>
                                <option value="Buckland">Buckland</option>
                                <option value="BurntPlan">BurntPlan</option>
                                <option value="JadeCoast">JadeCoast</option>
                                <option value="PadHill">PadHill</option>
                                <option value="RoniLand">RoniLand</option>
                                <option value="BeautyLake">BeautyLake</option>
                                <option value="BlizzardBay">BlizzardBay</option>
                                <option value="LushField">LushField</option>
                                <option value="DustyPlan">DustyPlan</option>
                                <option value="IceRiver">IceRiver</option>
                                <option value="GreenGuilty">GreenGuilty</option>
                                <option value="AzureField">AzureField</option>
                                <option value="EosBeach">EosBeach</option>
                                <option value="TwilightBay">TwilightBay</option>
                                <option value="Gray Plain">Gray Plain</option>
                                <option value="SandSnow">SandSnow</option>
                                <option value="Craglslet">Craglslet</option>
                                <option value="SkyotHill">SkyotHill</option>
                                <option value="GreenHill">GreenHill</option>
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