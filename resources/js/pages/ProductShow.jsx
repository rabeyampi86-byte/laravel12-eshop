import { useForm } from "@inertiajs/react";
import ProductCard from "../components/shop/ProductCard";
import ShopLayout from "../layouts/ShopLayout";

// The template "Shop Item": a big photo, the details, and related products below.
export default function ProductShow({ product, related }) {
    const { data, setData, post, processing, errors } = useForm({ quantity: 1 });
    const submit = (e) => {
        e.preventDefault();
        post(`/cart/${product.id}`, { preserveScroll: true });
    };

    return (
        <ShopLayout title={product.name}>
            {/* Product section */}
            <div className="row gx-4 gx-lg-5 align-items-center mb-5">
                <div className="col-md-6">
                    {product.image_url ? (
                        <img
                            className="card-img-top mb-5 mb-md-0 rounded"
                            src={product.image_url}
                            alt={product.name}
                        />
                    ) : (
                        <div className="bg-light rounded p-5 text-center mb-5 mb-md-0">
                            <i className="bi bi-image display-1 text-secondary"></i>
                        </div>
                    )}
                </div>
                <div className="col-md-6">
                    <div className="small mb-1">{product.category.name}</div>
                    <h1 className="display-5 fw-bolder">{product.name}</h1>
                    <div className="fs-5 mb-4">
                        <span>৳{product.price}</span>
                        <span className="text-secondary fs-6 ms-3">
                            {product.stock > 0 ? `${product.stock} in stock` : "Sold out"}
                        </span>
                    </div>
                    <p className="lead">{product.description}</p>
                    {product.stock > 0 && (
                        <form className="d-flex" onSubmit={submit}>
                            <input
                                className="form-control text-center me-3"
                                id="inputQuantity"
                                type="number"
                                min="1"
                                max={product.stock}
                                aria-label="Quantity"
                                value={data.quantity}
                                onChange={(e) => setData("quantity", e.target.value)}
                                style={{ maxWidth: "5rem" }}
                            />
                            <button
                                className="btn btn-outline-dark flex-shrink-0"
                                disabled={processing}
                            >
                                <i className="bi-cart-fill me-1"></i>
                                Add to cart
                            </button>
                        </form>
                    )}
                    {errors.quantity && (
                        <div className="text-danger mt-2">{errors.quantity}</div>
                    )}
                </div>
            </div>

            {/* Related items section: only when the category has other products */}
            {related.length > 0 && (
                <section className="pt-5 border-top">
                    <h2 className="fw-bolder mb-4">Related products</h2>
                    <div className="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4">
                        {related.map((item) => (
                            <ProductCard key={item.id} product={item} />
                        ))}
                    </div>
                </section>
            )}
        </ShopLayout>
    );
}
