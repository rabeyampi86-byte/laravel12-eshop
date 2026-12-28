import { Link, router, usePage } from "@inertiajs/react";

// The template's navigation bar, with the shop's own links.
export default function Navbar() {
    // props: the data Laravel shares with every page. url: the address of this page.
    const { props, url } = usePage();
    const { auth, cartCount } = props;
    const user = auth.user;

    // "nav-link active" for the page we are on, "nav-link" for the others
    const linkClass = (path) =>
        url === path || url.startsWith(path + "?") ? "nav-link active" : "nav-link";

    return (
        <nav className="navbar navbar-expand-lg navbar-light bg-light">
            <div className="container px-4 px-lg-5">
                <Link className="navbar-brand" href="/">
                    My Shop
                </Link>
                <button
                    className="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span className="navbar-toggler-icon"></span>
                </button>
                <div className="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul className="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li className="nav-item">
                            <Link className={linkClass("/")} href="/">
                                Home
                            </Link>
                        </li>
                        <li className="nav-item dropdown">
                            <a
                                className="nav-link dropdown-toggle"
                                id="navbarDropdown"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                Shop
                            </a>
                            <ul className="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li>
                                    <Link className="dropdown-item" href="/">
                                        All products
                                    </Link>
                                </li>
                                <li>
                                    <hr className="dropdown-divider" />
                                </li>
                                <li>
                                    <Link className="dropdown-item" href="/?sort=price_low">
                                        Lowest price first
                                    </Link>
                                </li>
                                <li>
                                    <Link className="dropdown-item" href="/?sort=newest">
                                        New arrivals
                                    </Link>
                                </li>
                            </ul>
                        </li>
                        {user?.role === "customer" && (
                            <li className="nav-item">
                                <Link className={linkClass("/my-orders")} href="/my-orders">
                                    My orders
                                </Link>
                            </li>
                        )}
                        {/* The admin panel is a Blade page, so it needs a normal <a> */}
                        {user?.canAdmin && (
                            <li className="nav-item">
                                <a className="nav-link" href="/admin">
                                    Admin panel
                                </a>
                            </li>
                        )}
                    </ul>
                    <div className="d-flex align-items-center gap-2">
                        <Link className="btn btn-outline-dark" href="/cart">
                            <i className="bi-cart-fill me-1"></i>
                            Cart
                            <span className="badge bg-dark text-white ms-1 rounded-pill">
                                {cartCount}
                            </span>
                        </Link>
                        {user ? (
                            <button
                                className="btn btn-link text-dark text-decoration-none"
                                onClick={() => router.post("/logout")}
                            >
                                Logout ({user.name})
                            </button>
                        ) : (
                            // The login page is a Blade page too
                            <a
                                className="btn btn-link text-dark text-decoration-none"
                                href="/login"
                            >
                                Login
                            </a>
                        )}
                    </div>
                </div>
            </div>
        </nav>
    );
}
