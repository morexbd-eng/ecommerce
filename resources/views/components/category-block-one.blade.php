@push('scripts')
<script>
$(document).ready(function () {
    $.ajax({
        url: '/api/get-category/one',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.products && response.products.length > 0) {
                renderProducts(response.products, '#category1-products');
                $('#category1-title').text(response.category.name);
            } else {
                $('#category1-products').html('<div class="no-products" style="text-align: center; padding: 50px;"><p>No products found in this category.</p></div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading category one:', error);
            $('#category1-products').html('<div class="error-message" style="text-align: center; padding: 50px; color: red;"><p>Error loading products. Please try again later.</p></div>');
        }
    });
});

function renderProducts(products, containerId) {
    $(containerId).empty();
    
    var productsPerRow = 4;
    var productRows = [];
    
    for (var i = 0; i < products.length; i += productsPerRow) {
        productRows.push(products.slice(i, i + productsPerRow));
    }
    
    $.each(productRows, function(rowIndex, rowProducts) {
        var rowHtml = '<div class="products-item-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">';
        
        $.each(rowProducts, function(index, product) {
            var priceNew = parseFloat(product.price) || 0;
            var priceOld = parseFloat(product.old_price) || 0;
            
            var discountHtml = '';
            if (priceOld > 0 && priceOld > priceNew) {
                var discountPercent = Math.round(((priceOld - priceNew) / priceOld) * 100);
                discountHtml = '<span class="discount-badge">-' + discountPercent + '%</span>';
            }
            
            var productImage = product.image_url || product.image || 'https://placehold.co/400x500?text=' + encodeURIComponent(product.name || 'Product');
            var saleBadge = (product.is_sale || priceOld > priceNew) ? '<span class="sale-badge">Sale</span>' : '';
            
            rowHtml += `
                <div class="product-items" style="width: 25%; padding: 0 15px; margin-bottom: 30px;">
                    <div class="product-item-wrapper">
                        <div class="product-image-area" style="position: relative; overflow: hidden;">
                            <a href="/product/${product.slug || product.id}" class="product-link">
                                <img src="${productImage}" alt="${escapeHtml(product.name)}" style="width: 100%; height: auto;">
                                ${saleBadge}
                                ${discountHtml}
                                <div class="product-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); opacity: 0; transition: 0.3s;">
                                    <div class="overlay-buttons" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                                        <button class="overlay-btn quick-view" onclick="quickview('${product.id}')" title="Quick View">
                                            <i class="fa fa-search"></i>
                                        </button>
                                        <button class="overlay-btn add-to-wishlist" onclick="wishlist.add('${product.id}')" title="Add to Wishlist">
                                            <i class="fa fa-heart"></i>
                                        </button>
                                        <button class="overlay-btn add-to-compare" onclick="compare.add('${product.id}')" title="Add to Compare">
                                            <i class="fa fa-exchange"></i>
                                        </button>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="product-info-area" style="padding: 15px; text-align: center;">
                            <h3 class="product-title" style="margin: 0 0 10px; font-size: 16px;">
                                <a href="/product/${product.slug || product.id}">${escapeHtml(product.name)}</a>
                            </h3>
                            
                            <div class="product-price" style="margin-bottom: 10px;">
                                <span class="price-new" style="color: #e74c3c; font-weight: bold; font-size: 18px;">$${priceNew.toFixed(2)}</span>
                                ${priceOld > 0 ? `<span class="price-old" style="text-decoration: line-through; color: #999; margin-left: 8px;">$${priceOld.toFixed(2)}</span>` : ''}
                            </div>
                            
                            <div class="product-rating" style="margin-bottom: 10px;">
                                <i class="fa fa-star" style="color: #ffc107;"></i>
                                <i class="fa fa-star" style="color: #ffc107;"></i>
                                <i class="fa fa-star" style="color: #ffc107;"></i>
                                <i class="fa fa-star" style="color: #ffc107;"></i>
                                <i class="fa fa-star-half-o" style="color: #ffc107;"></i>
                                <span class="rating-count" style="color: #999;">(5)</span>
                            </div>
                        </div>
                        
                        <div class="product-bottom-area" style="text-align: center; padding: 0 15px 15px;">
                            <button class="add-to-cart-btn" onclick="cart.add('${product.id}')" style="background: #3498db; color: white; border: none; padding: 8px 20px; border-radius: 4px; cursor: pointer;">
                                <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        rowHtml += '</div>';
        $(containerId).append(rowHtml);
    });
}

function escapeHtml(text) {
    if (!text) return '';
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

window.quickview = function(productId) {
    window.location.href = '/quickview/' + productId;
};
</script>
@endpush

<section id="box-link1">
    <div class="category-one">
        <div class="category-title">
            <h2 class="title" id="category1-title">Category One</h2>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="default-nav">

                    <div class="modcontent">
                        <div id="so_listing_tabs_1" class="so-listing-tabs first-load">
                            <div class="products-wrap">
                                <div class="wap-listing-tabs products-items-container products-list grid">
                                    <div class="products-items products-items-selected items-category-1" data-total="16">
                                        <div id="category1-products" class="products-items-inner products-slider">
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