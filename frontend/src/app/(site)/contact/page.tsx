import ContactForm from "@/app/components/contact-form";
import Faq from "@/app/components/home/faq";
import { Metadata } from "next";

export const metadata: Metadata = {
    title: "Contact | FlyingDarkDev",
};

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

async function getPageContent() {
    try {
        const res = await fetch(`${backendBaseUrl}/api/public/page-data`, { cache: "no-store" });
        if (res.ok) {
            return await res.json();
        }
    } catch (error) {
        console.error("Error fetching contact content:", error);
    }

    return null;
}

export default async function Page() {
    const pageData = await getPageContent();
    const contactContentHtml = pageData?.contactContentHtml;
    const contactFormEnabled = pageData?.contactFormEnabled ?? true;

    return (
        <main>
            {contactContentHtml ? (
                <section className="container py-16">
                    <div
                        className="prose max-w-none dark:prose-invert"
                        dangerouslySetInnerHTML={{ __html: contactContentHtml }}
                    />
                </section>
            ) : (
                <>
                    {contactFormEnabled && <ContactForm />}
                    <Faq />
                </>
            )}
        </main>
    );
};
