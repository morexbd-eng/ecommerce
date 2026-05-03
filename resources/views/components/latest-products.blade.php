<section class="py-2">
    <div class="container">

        <header class="mb-6">
            <h4>New products</h4>
        </header>

        <div id="recommended-products" class="row row-cols-2 gap-cols-4 gap-rows-8 md:row-cols-3 lg:row-cols-5">
            <p>Loading...</p>
        </div>

    </div>
</section>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('recommended-products');
        fetch('/api/get-products')
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    container.innerHTML = "<p>Failed to load products</p>";
                    return;
                }

                let html = '';
                let limit = 10;
                data.products.slice(0, limit).forEach(product => {
                    html += `
                <div>
                    <figure>
                        <a href="/product/${product.slug}" class="d-block overflow-hidden rounded bg-neutral-200">
                            <img src="/storage/${product.image}" class="w-100 h-55">
                        </a>

                        <figcaption class="p-2 d-grid gap-2">
                            <p>
                                <a href="/product/${product.slug}" class="text-initial hover:text-primary text-decoration-none">
                                    ${product.name}
                                </a>
                            </p>

                            <p class="text-secondary d-flex align-items-center gap-2 text-sm">
                                ⭐ <span>${product.rating ?? '4.0'} (${product.reviews ?? 0} reviews)</span>
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>৳ ${product.price}</strong>
                                </div>

                                <a href="#" class="btn btn-default btn-icon add-to-cart" data-id="${product.id}">
                                    🛒
                                </a>
                            </div>
                        </figcaption>
                    </figure>
                </div>
                `;
                });

                container.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                container.innerHTML = "<p>Error loading products</p>";
            });
    });
</script>
