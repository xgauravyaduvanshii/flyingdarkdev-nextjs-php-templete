import './globals.css'
import Header from './components/layout/header'
import Footer from './components/layout/footer/Footer'
import Providers from '../providers/Provider'
import type { Metadata } from 'next'

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

export async function generateMetadata(): Promise<Metadata> {
  try {
    const res = await fetch(`${backendBaseUrl}/api/public/layout-data`, {
      cache: "no-store",
    });

    if (res.ok) {
      const data = await res.json();
      const favicon = data?.branding?.favicon || "/favicon.ico";

      return {
        icons: {
          icon: favicon,
        },
      };
    }
  } catch (error) {
    console.error("Error fetching favicon:", error);
  }

  return {
    icons: {
      icon: "/favicon.ico",
    },
  };
}

export default function RootLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <html lang="en" suppressHydrationWarning>
      <body>
        <Providers>
          <Header />
          {children}
          <Footer />
        </Providers>
      </body>
    </html>
  )
}
