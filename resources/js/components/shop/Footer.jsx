// The template's footer. The year changes by itself.
export default function Footer() {
    return (
        <footer className="py-5 bg-dark">
            <div className="container">
                <p className="m-0 text-center text-white">
                    Copyright &copy; My Shop {new Date().getFullYear()}
                </p>
            </div>
        </footer>
    );
}
