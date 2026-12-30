import Alpine from "alpinejs";
import faqPage from "./components/faq-page";
import dashboardPage from "./components/dashboard-page";

Alpine.data("faqPage", faqPage);
Alpine.data("dashboardPage", dashboardPage);

window.Alpine = Alpine;
Alpine.start();
