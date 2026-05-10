

       <form action="shedual.php" method="post" enctype="multipart/form-data">
                        <div id="oneway" class="tab-pane active">
                            <div class="row">
                                <div class="col-12">
                                    <div class="search-pan row mx-0 theme-border-radius">
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" name="froute" class="form-control ps-5" id="onewayOrigin"
                                                    placeholder="Origin"  list="programmingLanguages">





                                                <button class="pos-swap"><i
                                                        class="bi bi-arrow-left-right pl-1"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" name="lroute" class="form-control ps-5" id="onewayDestination"
                                                    placeholder="Destination" list="programmingLanguages">
                                            </div>
                                        </div>


                                        <datalist id="programmingLanguages">
                <option >Bhavanger</option>
                <option >Rajakot</option>
                <option >Surat</option>
                <option >Palitana</option>
                

               
            </datalist>
                                        <div class="col-12 col-lg-4 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                            <div class="form-control form-group d-flex">
                                                <i class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                <span class="dep-date-input">
                                                    <input type="date"  name="date" class="cal-input" placeholder="Depart Date" value="01-01-2024" 
                                                    >
                                                </span>
                                            </div>
                                        </div>
                                          <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-person position-absolute h2 icon-pos"></i>
                                                <input type="number" name="user" class="form-control ps-5" id="onewayOrigin"
                                                    placeholder="Total Person">
                                               
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-2 px-0" style="position: relative;left: 100px;">
                                            <button type="submit" name="app" value="submit" class="btn btn-search"
                                                onclick="window.location.href='schedule.php';">
                                                <span class="fw-bold">Search</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <div class="row">
                                        <!--<div class="col-12">
                                            <div class="form-check-inline">
                                                <label class="check-wrap">Refundable Bus
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="check-wrap"> Non Stop Bus
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                            <!--<div class="form-check-inline">
                                                <label class="check-wrap"> GDS Special Return
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>