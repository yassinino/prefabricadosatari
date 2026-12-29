            <!-- SECTION CONTENT --> 
            <div class="section-full p-t40 p-b50">
                <div class="container-fluid">
                    <div class="row">
                        <div class="wt-box col-xl-12 col-lg-12 col-md-12 m-b30 bg-gray p-t40">
                                <h4>Accesos para tu vallado</h4>
                                <h1>Puertas metálicas para vehículos y peatones</h1>

                                <p class="p-t20">
                                    Indica el ancho y la altura del hueco, el sentido de apertura y si el acceso será peatonal o para vehículos.
                                    El instalador debe comprobar las medidas definitivas entre postes antes de fabricar la puerta.
                                </p>


                        </div>
                        
                            
                            
                            
                        
                    </div>

                    <div class="row text-center">

                    @foreach($this->products as $product)

                        <div class="wt-box col-xl-12 col-lg-12 col-md-12 m-b30">
                                @if ($product->thumbnail)
                                        <img src="{{ $product->thumbnail->getUrl() }}"
                                            alt="{{ $product->translateAttribute('name') }}" />
                                @endif
                                <h2 style="margin-top: 10px;">{{ $product->translateAttribute('name') }}</h2>
                                <p><a href="/contact">Consultar medidas y acabados del modelo {{ $product->translateAttribute('name') }}</a></p>
                        </div>

                    @endforeach

                    </div>
                </div>
            </div>