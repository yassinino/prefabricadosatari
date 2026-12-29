<div class="section-full p-t40 p-b50">
                <div class="container">
                    <div class="section-content">
                    	<div class="row">
                            <div class="col-lg-12 col-md-12"> 

                                <div class="p-b40">
                                    <h1 class="text-center">Catálogo de vallas prefabricadas de hormigón</h1>
                                    <p class="text-center">Explora los modelos y acabados para cerramientos de parcelas, jardines y fincas. Suministro de paneles y pilares de hormigón desde Tarragona para toda España. <a href="/contact">Solicita presupuesto</a>.</p>
                                </div>
                                
                                <div class="row product-detail">

                                    @foreach($products as $product)

                                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                                        <x-product-card :product="$product" :type="$product->collections[0]->translateAttribute('name')"/>
                                    </div>

                                    @endforeach



                                    <button class="btn" wire:click="loadMore">Cargar más</button>
                                   
                                </div>
                                
                            </div>
                       </div> 
                   </div>
                 </div>
</div>

