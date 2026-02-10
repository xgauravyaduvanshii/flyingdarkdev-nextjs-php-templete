import { Metadata } from "next";

export const metadata: Metadata = {
    title: "Terms & Condition | FlyingDarkDev",
};

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

async function getPageContent() {
    try {
        const res = await fetch(`${backendBaseUrl}/api/public/page-data`, { cache: "no-store" });
        if (res.ok) {
            return await res.json();
        }
    } catch (error) {
        console.error("Error fetching terms content:", error);
    }

    return null;
}

export default async function Page() {
    const pageData = await getPageContent();
    const termsContentHtml = pageData?.termsContentHtml;

    return (
        <section>
            <div
                className="relative w-full pt-44 2xl:pb-20 pb-10 before:absolute before:w-full before:h-full before:bg-linear-to-r before:from-blue_gradient before:via-white before:to-yellow_gradient before:rounded-full before:top-24 before:blur-3xl before:-z-10 dark:before:from-dark_blue_gradient dark:before:via-black dark:before:to-dark_yellow_gradient dark:before:rounded-full dark:before:blur-3xl dark:before:-z-10"
            >
                <div className="container relative z-10">
                    <div className='flex flex-col gap-5'>
                        <h1 className='md:text-6xl text-4xl font-medium text-center'>
                            Professional Partnership Agreement
                        </h1>
                        <div className="bg-white dark:bg-dark_black p-8 rounded-2xl">
                            {termsContentHtml ? (
                                <div
                                    className="prose max-w-none dark:prose-invert"
                                    dangerouslySetInnerHTML={{ __html: termsContentHtml }}
                                />
                            ) : (
                                <>
                                    <p>
                                        This Professional Partnership Agreement ("<span className="font-semibold">Agreement</span>") is established between FlyingDarkDev ("<span className="font-semibold">FlyingDarkDev</span>") and the entity or individual engaging our premium digital services ("<span className="font-semibold">Client</span>"). This Agreement outlines the terms governing our collaborative relationship and becomes effective on the earlier of (a) Client's initial access to our services through our digital platform or (b) the execution date of the first service agreement. FlyingDarkDev may update this Agreement periodically to enhance our service excellence and partnership standards.
                                    </p>
                                    <p className="mt-5">
                                        Key terms are defined as specified in Section 1 or where first introduced throughout this Agreement.
                                    </p>
                                    <div className="my-6">
                                        <h4 className="font-semibold">1. Service Definitions</h4>
                                        <ul className="mt-6">
                                            <li>
                                                <p>
                                                    <span className="font-semibold">1.1 "Authorized Devices"</span>
                                                    refers to computers, mobile devices, or other technology platforms through which FlyingDarkDev's premium services may be accessed and utilized.
                                                </p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">1.2 "Digital Assets"</span>
                                                    encompasses code, content, graphics, designs, documentation, or materials created by Clients and their teams using FlyingDarkDev's platform or imported into our ecosystem.
                                                </p>
                                            </li>
                                            <li className="mt-5">
                                                <p><span className="font-semibold">1.3 "Technical Documentation"</span>
                                                    refers to comprehensive technical resources provided by FlyingDarkDev to Clients and their teams, available in both digital and physical formats, detailing optimal utilization of our advanced services and platforms.</p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">1.4 "Premium Services"</span>
                                                    FlyingDarkDev's cutting-edge web-based solutions and proprietary technologies, including sophisticated desktop and mobile applications. Each service agreement specifies detailed Client subscription arrangements.
                                                </p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">
                                                        1.5 "Service Agreement"
                                                    </span>
                                                    represents a mutually executed document between both Parties, specifying the premium digital solutions and services to be delivered by FlyingDarkDev under this professional partnership.
                                                </p>
                                                <p>
                                                    <span className="font-semibold">
                                                        1.6 "Enhancement Modules"
                                                    </span>
                                                    or
                                                    <span className="font-semibold">
                                                        "Premium Components"
                                                    </span>
                                                    refers to advanced add-on functionalities available within our Premium Services. These modules may be developed by FlyingDarkDev, Clients, or third-party innovators. FlyingDarkDev provides comprehensive support for native modules while making reasonable efforts to assist with third-party integrations, though warranty exclusions apply to external components.
                                                </p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">
                                                        1.7 "Team Members"
                                                    </span>
                                                    refers to employees, contractors, or representatives associated with the Client who have been granted access to FlyingDarkDev's premium services and platforms.</p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">1.8 "Digital Solutions"</span>
                                                    encompasses FlyingDarkDev's comprehensive SaaS platform, advanced web development tools, and sophisticated design applications, including premium desktop and mobile solutions. Each service agreement details Client's specific subscription arrangements.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <div className="my-6">
                                        <h4 className="font-semibold">2. Service Licensing & Access</h4>
                                        <ul className="mt-6">
                                            <li>
                                                <p>
                                                    <span className="font-semibold">2.1 Premium Services Access</span>{" "}
                                                    FlyingDarkDev grants Client a non-exclusive, non-transferable license throughout the subscription term to: (a) utilize our Premium Services and install desktop/mobile applications on authorized devices exclusively for Client's internal business operations in accordance with our Technical Documentation, and/or (b) access our sophisticated SaaS platform, hosted systems, and design tools under the FlyingDarkDev ecosystem. All services are delivered through secure digital channels.
                                                </p>
                                            </li>
                                            <li className="mt-5">
                                                <p>
                                                    <span className="font-semibold">2.2 Service Provisioning</span>{" "}
                                                    FlyingDarkDev will provide Clients with secure access credentials, advanced security protocols, comprehensive policies, and network connectivity ("<span className="font-semibold">Access Protocols</span>") to enable seamless access to our Premium Services. Access to our infrastructure beyond these designated protocols is strictly prohibited. Clients may designate Team Members as administrators to manage service utilization on their behalf. Client maintains full responsibility for all actions conducted by their authorized Team Members.</p>
                                            </li>
                                        </ul>
                                    </div>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
};
