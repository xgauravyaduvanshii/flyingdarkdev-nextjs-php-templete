import { NextResponse } from "next/server";

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

const headerData = [
    { label: 'About us', href: '/#aboutus' },
    { label: 'Services', href: '/#services' },
    { label: 'Contact', href: '/contact' },
];

const footerData = {
    brand: {
        name: "FlyingDarkDev",
        tagline: "Transforming visions into digital masterpieces. Let's architect extraordinary experiences together.",
        socialLinks: [
            {
                icon: "/images/home/footerSocialIcon/twitter.svg",
                dark_icon: "/images/home/footerSocialIcon/twitter_dark.svg",
                link: "https://twitter.com/DarkDev064"
            },
            {
                icon: "/images/home/footerSocialIcon/linkedin.svg",
                dark_icon: "/images/home/footerSocialIcon/linkedin_dark.svg",
                link: "https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318"
            },
            {
                icon: "/images/home/footerSocialIcon/dribble.svg",
                dark_icon: "/images/home/footerSocialIcon/dribble_dark.svg",
                link: "https://dribbble.com"
            },
            {
                icon: "/images/home/footerSocialIcon/instagram.svg",
                dark_icon: "/images/home/footerSocialIcon/instagram_dark.svg",
                link: "https://instagram.com"
            }
        ]
    },
    sitemap: {
        name: "Sitemap",
        links: [
            { name: "Contact us", url: "/contact" },
            { name: "About us", url: "/#aboutus" },
            { name: "Work", url: "/#work" },
            { name: "Services", url: "/#services" },
            { name: "Pricing", url: "/#pricing" }
        ]
    },
    otherPages: {
        name: "Other Pages",
        links: [
            { name: "Error 404", url: "/not-found" },
            { name: "Terms & Conditions", url: "/terms-and-conditions" },
            { name: "Privacy Policy", url: "/privacy-policy" },
            { name: "Documentation", url: "/documentation" }
        ]
    },
    contactDetails: {
        name:"Contact Details",
        address: "Digital Innovation FlyingDarkDev , India",
        email: "hello@flyingdarkdev.com",
        phone: "+91 9876543210"
    },
    copyright: "©2025 FlyingDarkDev. All Rights Reserved"
};

export const GET = async () => {
  try {
    const res = await fetch(`${backendBaseUrl}/api/public/layout-data`, {
      cache: "no-store",
    });

    if (res.ok) {
      const data = await res.json();
      return NextResponse.json(data);
    }
  } catch (error) {
    console.error("Error fetching backend layout-data:", error);
  }

  return NextResponse.json({
    headerData,
    footerData,
    branding: {
      logoLight: "/images/logo/logo.svg",
      logoDark: "/images/logo/DarkModeLogo.svg",
      favicon: "/favicon.ico",
    },
    auth: {
      enableSignIn: true,
      enableSignUp: true,
      providers: {
        github: { enabled: false },
        google: { enabled: false },
      },
    },
  });
};
