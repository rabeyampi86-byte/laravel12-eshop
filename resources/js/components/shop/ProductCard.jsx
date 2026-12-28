import { Link, router } from "@inertiajs/react";

// One product card from the template. Home and the product page both use it.
export default function ProductCard({ product }) {
    const soldOut = product.stock === 0;
    const addToCart = () =>
        router.post(`/cart/${product.id}`, { quantity: 1 }, { preserveScroll: true });

    return (
        <div className="col mb-5">
            <div className="card h-100">
                {/* The template's "Sale" badge, used here for "Sold out" */}
                {soldOut && (
                    <div
                        className="badge bg-dark text-white position-absolute"
                        style={{ top: "0.5rem", right: "0.5rem" }}
                    >
                        Sold out
                    </div>
                )}
                {product.image_url ? (
                    <img
                        className="card-img-top product-img"
                        src={product.image_url}
                        alt={product.name}
                    />
                ) : (
                    // No photo yet: a grey box with an image icon
                    <div className="product-img bg-light d-flex">
                        <i className="bi bi-image fs-1 text-secondary m-auto"></i>
                    </div>
                )}
                <div className="card-body p-4">
                    <div className="text-center">
                        <div className="small text-secondary">{product.category?.name}</div>
                        <h5 className="fw-bolder">
                            <Link
                                className="text-dark text-decoration-none"
                                href={`/products/${product.id}`}
                            >
                                {product.name}
                            </Link>
                        </h5>
                        ৳{product.price}
                    </div>
                </div>
                <div className="card-footer p-4 pt-0 border-top-0 bg-transparent">
                    <div className="text-center">
                        <button
                            className="btn btn-outline-dark mt-auto"
                            disabled={soldOut}
                            onClick={addToCart}
                        >
                            {soldOut ? "Sold out" : "Add to cart"}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}
