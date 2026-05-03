<section class="py-2">
    <div class="container">

        <header class="mb-6">
            <h4>Featured items</h4>
        </header>

        <div id="featured-products" class="row row-cols-2 gap-cols-4 gap-rows-8 md:row-cols-3 lg:row-cols-5">

            <!-- Products will load here -->

        </div>

    </div>
</section>
<script>
    $(document).ready(function() {

        function loadFeatured() {
            $('#featured-products').html('<p>Loading...</p>');

            $.ajax({
                url: "/api/get-featured",
                type: "GET",
                success: function(res) {
                    if (res.success && res.products.length > 0) {
                        renderProducts(res.products);
                    } else {
                        $('#featured-products').html('<p>No products found</p>');
                    }
                },
                error: function() {
                    $('#featured-products').html('<p>Error loading products</p>');
                }
            });
        }

        function renderProducts(products) {

            let html = '';
            let limit = 10;
            products.slice(0, limit).forEach(product => {

                html += `
            <div>
                <figure>

                    <a href="/product/${product.slug}" 
                       class="d-block overflow-hidden rounded bg-neutral-200">

                        <img src="${product.image ? '/storage/' + product.image : '/images/default.png'}"
                             class="w-100 h-55 object-fit-cover">
                    </a>

                    <figcaption class="p-2 d-grid gap-2">

                        <p>
                            <a href="/product/${product.slug}" 
                               class="text-initial hover:text-primary text-decoration-none">

                                ${escapeHtml(product.name)}
                            </a>
                        </p>

                        <p class="text-secondary text-sm">
                            ${product.category ? product.category.name : ''}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <strong>৳ ${product.price}</strong>
                            </div>

                            <button class="btn btn-default btn-icon add-to-cart" 
                                    data-id="${product.id}">
                                🛒
                            </button>

                        </div>

                    </figcaption>

                </figure>
            </div>
            `;
            });

            $('#featured-products').html(html);
        }

        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }

        loadFeatured();
    });
</script>
