@push('scripts')
<script>
$(document).ready(function () {
    $.ajax({
        url: '/api/get-category/two',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.products && response.products.length > 0) {
                renderProducts(response.products, '#category2-products');
                $('#category2-title').text(response.category.name);
            } else {
                $('#category2-products').html('<div class="no-products" style="text-align: center; padding: 50px;"><p>No products found in this category.</p></div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading category two:', error);
            $('#category2-products').html('<div class="error-message" style="text-align: center; padding: 50px; color: red;"><p>Error loading products. Please try again later.</p></div>');
        }
    });
});
</script>
@endpush

<section id="box-link2" class="section-style">
    <div class="container page-builder-ltr">
        <div class="row row-style row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="default-nav">
                    <div class="head-title font-ct">
                        <h2 class="modtitle" id="category2-title">Category Two</h2>
                    </div>

                    <div class="category-content">
                        <div id="so_listing_tabs_2" class="so-listing-tabs first-load">
                            <div class="products-wrap">
                                <div class="wap-listing-tabs products-items-container products-list grid">
                                    <div class="products-items products-items-selected items-category-2" data-total="16">
                                        <div id="category2-products" class="products-items-inner products-slider">
                                            <div class="loading-products">
                                                <i class="fa fa-spinner fa-spin" style="font-size: 30px;"></i>
                                                <p>Loading products...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>