import { Link, router } from "@inertiajs/react";
import { useState } from "react";
import Header from "../components/shop/Header";
import ProductCard from "../components/shop/ProductCard";
import ShopLayout from "../layouts/ShopLayout";

export default function Home({ products, categories, filters }) {
    const [form, setForm] = useState({
        search: filters.search ?? "",
        category: filters.category ?? "",
        min: filters.min ?? "",
        max: filters.max ?? "",
        sort: filters.sort ?? "newest",
    });
    const change = (e) => setForm({ ...form, [e.target.name]: e.target.value });
    const submit = (e) => {
        e.preventDefault();
        // Send only the filters that are filled in, to keep the URL short
        const filled = Object.fromEntries(
            Object.entries(form).filter(([, value]) => value !== ""),
        );
        router.get("/", filled, { preserveState: true });
    };
    return (
        <ShopLayout
            title="Products"
            header={<Header title="Shop in style" subtitle="Good things for your home" />}
        >
            <form className="row g-2 mb-4" onSubmit={submit}>
                <div className="col-md-3">
                    <input
                        className="form-control"
                        name="search"
                        placeholder="Search products"
                        aria-label="Search products"
                        value={form.search}
                        onChange={change}
                    />
                </div>
                <div className="col-md-2">
                    <select
                        className="form-select"
                        name="category"
                        aria-label="Category"
                        value={form.category}
                        onChange={change}
                    >
                        <option value="">All categories</option>
                        {categories.map((c) => (
                            <option key={c.id} value={c.id}>
                                {c.name}
                            </option>
                        ))}
                    </select>
                </div>
                <div className="col-6 col-md-1">
                    <input
                        className="form-control"
                        type="number"
                        min="0"
                        name="min"
                        placeholder="Min ৳"
                        aria-label="Minimum price"
                        value={form.min}
                        onChange={change}
                    />
                </div>
                <div className="col-6 col-md-1">
                    <input
                        className="form-control"
                        type="number"
                        min="0"
                        name="max"
                        placeholder="Max ৳"
                        aria-label="Maximum price"
                        value={form.max}
                        onChange={change}
                    />
                </div>
                <div className="col-md-2">
                    <select
                        className="form-select"
                        name="sort"
                        aria-label="Sort by"
                        value={form.sort}
                        onChange={change}
                    >
                        <option value="newest">Newest</option>
                        <option value="price_low">Price: low to high</option>
                        <option value="price_high">Price: high to low</option>
                    </select>
                </div>
                <div className="col-md-3 d-flex gap-2">
                    <button className="btn btn-dark flex-grow-1">
                        Filter
                    </button>
                    <a className="btn btn-outline-secondary" href="/">
                        Clear
                    </a>
                </div>
            </form>
            {products.data.length === 0 && (
                <p>No products found. Try fewer filters.</p>
            )}
            {/* The template's product grid: 2 cards in a row on a phone, 3 on a tablet,
                4 on a wide screen */}
            <div className="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4">
                {products.data.map((product) => (
                    <ProductCard key={product.id} product={product} />
                ))}
            </div>
            <div className="d-flex justify-content-between mt-4">
                {products.prev_page_url ? (
                    <Link href={products.prev_page_url}>Previous</Link>
                ) : (
                    <span />
                )}
                {products.next_page_url && (
                    <Link href={products.next_page_url}>Next</Link>
                )}
            </div>
        </ShopLayout>
    );
}
