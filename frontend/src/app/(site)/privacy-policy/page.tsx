import { Metadata } from "next";

export const metadata: Metadata = {
    title: "Privacy Policy | FlyingDarkDev",
};

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

async function getPageContent() {
    try {
        const res = await fetch(`${backendBaseUrl}/api/public/page-data`, { cache: "no-store" });
        if (res.ok) {
            return await res.json();
        }
    } catch (error) {
        console.error("Error fetching privacy content:", error);
    }

    return null;
}

export default async function Page() {
    const pageData = await getPageContent();
    const privacyContentHtml = pageData?.privacyContentHtml;

    return (
        <section>
            <div
                className="relative w-full pt-44 2xl:pb-20 pb-10 before:absolute before:w-full before:h-full before:bg-linear-to-r before:from-blue_gradient before:via-white before:to-yellow_gradient before:rounded-full before:top-24 before:blur-3xl before:-z-10 dark:before:from-dark_blue_gradient dark:before:via-black dark:before:to-dark_yellow_gradient dark:before:rounded-full dark:before:blur-3xl dark:before:-z-10"
            >
                <div className="container relative z-10">
                    <div className='flex flex-col gap-5'>
                        <h1 className='md:text-6xl text-4xl font-medium text-center'>
                            Privacy Policy
                        </h1>
                        <div className="bg-white dark:bg-dark_black p-8 rounded-2xl">
                            {privacyContentHtml ? (
                                <div
                                    className="prose max-w-none dark:prose-invert"
                                    dangerouslySetInnerHTML={{ __html: privacyContentHtml }}
                                />
                            ) : (
                                <>
                                    <p>
                                        At FlyingDarkDev, we are committed to protecting your privacy and ensuring transparency in how we collect, use, and safeguard your personal information. This Privacy Policy explains the types of data we collect, how we use it, and the choices you have regarding your information.
                                    </p>

                                    <p className="mt-5">
                                        While using our Services, we may ask you to provide us with certain personally identifiable information that can be used to contact or identify you. For example, we collect information when you create an account, request customer support or otherwise communicate with us. The types of information we may collect include basic user information (such as your name, email address, social media avatar, telephone number and photograph), company information and any other information you choose to provide.
                                    </p>

                                    <h4 className="mt-8 font-semibold">Information We Collect</h4>
                                    <p className="mt-4">
                                        We collect information directly from you, automatically through your use of our Services, and from third-party integrations when applicable. This may include:
                                    </p>
                                    <ul className="mt-4 list-disc pl-5">
                                        <li>Account information such as name, email, and company details.</li>
                                        <li>Usage data including logins, feature usage, and device/browser details.</li>
                                        <li>Support communications and feedback.</li>
                                    </ul>

                                    <h4 className="mt-8 font-semibold">How We Use Information</h4>
                                    <p className="mt-4">
                                        We use the collected information to provide, improve, and personalize our Services, as well as to communicate with you about updates, security, or support requests. We do not sell your personal data to third parties.
                                    </p>

                                    <h4 className="mt-8 font-semibold">Your Choices</h4>
                                    <p className="mt-4">
                                        You can access, update, or delete your account information at any time. If you have questions about privacy practices, please contact our support team.
                                    </p>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
};
