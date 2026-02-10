import { Configuration } from '@/app/components/documentation/Configuration'
import { DocNavigation } from '@/app/components/documentation/DocNavigation'
import { Introduction } from '@/app/components/documentation/Introduction'
import { PackageStructure } from '@/app/components/documentation/PackageStructure'
import { QuickStart } from '@/app/components/documentation/QuickStart'
import { Metadata } from 'next'
import { HeroSection } from '@/app/components/documentation/HeroSection'

export const metadata: Metadata = {
  title: 'Documentation | FlyingDarkDev',
  description: 'Comprehensive documentation for FlyingDarkDev - Modern web development solutions',
}

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

async function getPageContent() {
  try {
    const res = await fetch(`${backendBaseUrl}/api/public/page-data`, { cache: "no-store" });
    if (res.ok) {
      return await res.json();
    }
  } catch (error) {
    console.error("Error fetching documentation content:", error);
  }

  return null;
}

export default async function Page() {
  const pageData = await getPageContent();
  const documentationContentHtml = pageData?.documentationContentHtml;

  return (
    <div className='dark:bg-dark_black min-h-screen'>
      <HeroSection />

      <div className='container'>
        {documentationContentHtml ? (
          <div className='py-16'>
            <div
              className='prose max-w-none dark:prose-invert'
              dangerouslySetInnerHTML={{ __html: documentationContentHtml }}
            />
          </div>
        ) : (
          <div className='grid grid-cols-12 gap-6 pt-16 pb-20'>
            <div className='lg:col-span-4 col-span-12 lg:block hidden'>
              <div className='sticky top-24'>
                <DocNavigation />
              </div>
            </div>

            <div className='lg:col-span-8 col-span-12 space-y-8'>
              <Introduction />
              <PackageStructure />
              <QuickStart />
              <Configuration />
            </div>
          </div>
        )}
      </div>
    </div>
  )
}
