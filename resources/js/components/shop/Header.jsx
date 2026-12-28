// The big dark banner at the top of the template's home page.
// The text comes in as props, so any page can use it with its own words.
export default function Header({ title, subtitle }) {
    return (
        <header className="bg-dark py-5">
            <div className="container px-4 px-lg-5 my-5">
                <div className="text-center text-white">
                    <h1 className="display-4 fw-bolder">{title}</h1>
                    {subtitle && (
                        <p className="lead fw-normal text-white-50 mb-0">{subtitle}</p>
                    )}
                </div>
            </div>
        </header>
    );
}
