@props(['product'])
@php
    $atariGroups = $product->collections->toBase()->map(function ($group) {
        return $group->translateAttribute('name');
    });
@endphp
@unless($atariGroups->contains('Doble cara'))

                        <div class="wt-box wt-product-box">
                            <div class="wt-thum-bx wt-img-overlay1 wt-img-effect zoom">
                                @if ($product->thumbnail)
                                
                                    <img src="{{ $product->thumbnail->getUrl('medium') }}"
                                        alt="{{ $product->translateAttribute('name') }}" />
                                @endif

                                <div class="overlay-bx">
                                                    <div class="overlay-icon">
                                                        <a class="mfp-link" href="javascript:void(0);" wire:click="addToFavorite({{ $product->id }})">
                                                            <i class="fa fa-heart wt-icon-box-xs"></i>
                                                        </a>
                                                  </div>
                                </div>

                            </div>

                            <div class="wt-info">
                                <div class="p-a10 bg-white">
                                    <h4 class="wt-title">
                                        <a href="{{ route('product.view', $product->defaultUrl->slug) }}">{{ strlen($product->translateAttribute('name')) > 30 ? substr($product->translateAttribute('name'),0,30)."..." : $product->translateAttribute('name');  }}</a>
                                    </h4>
                                    <hr>
                                    <p>

                                        @if($atariGroups->contains('Pilares'))
                                    Pilar de hormigón para vallados. Consulta la sección y el refuerzo de esta referencia.
                                @elseif($atariGroups->intersect(['Modern Line', 'Aero Line', 'Simple Line', 'Nature Line'])->isNotEmpty())
                                    Panel de hormigón de la colección {{ $atariGroups->intersect(['Modern Line', 'Aero Line', 'Simple Line', 'Nature Line'])->first() }}. Ver medidas y acabado.
                                @else
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $product->translateAttribute('description')), 100) }}
                                @endif

                                    </p>
                                    <x-product-price :product="$product"/>

                                    <div>
                                    <a href="{{ route('product.view', $product->defaultUrl->slug) }}" class="m-b5 mt-3 output-button" type="button">
                                        <span class="site-button-inr ">Ver Detalles</span>
                                    </a>
                                    </div>
                                    
                                </div>
                                <div class="p-t10">
                                   
                                </div>
                            </div>
                        </div>


@endunless
