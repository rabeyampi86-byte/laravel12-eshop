import { Head, usePage } from "@inertiajs/react";
import Footer from "../components/shop/Footer";
import Navbar from "../components/shop/Navbar";

// Every shop page: the template's navbar, an optional banner, the page, the footer.
export default function ShopLayout({ title, header, children }) {
    const { message } = usePage().props;
    return (
        <div className="d-flex flex-column min-vh-100">
            <Head title={title} />
            <Navbar />
            {header}
            <main className="container px-4 px-lg-5 py-5 flex-grow-1">
                {message.success && (
                    <div className="alert alert-success">{message.success}</div>
                )}
                {message.error && <div className="alert alert-danger">{message.error}</div>}
                {children}
            </main>
            <Footer />
        </div>
    );
}
