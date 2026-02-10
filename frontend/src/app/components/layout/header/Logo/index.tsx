import Image from 'next/image';
import Link from 'next/link';

interface HeaderProps {
    logoLight?: string;
    logoDark?: string;
}

const Logo: React.FC<HeaderProps> = ({ logoLight, logoDark }) => {
    const lightSrc = logoLight || "/images/logo/logo.svg";
    const darkSrc = logoDark || "/images/logo/DarkModeLogo.svg";
    const lightExternal = /^https?:/i.test(lightSrc);
    const darkExternal = /^https?:/i.test(darkSrc);

    return (
        <Link href="/">
            <Image
                src={lightSrc}
                alt="logo"
                width={117}
                height={34}
                style={{ width: 'auto', height: 'auto' }}
                quality={100}
                priority={true}
                unoptimized={lightExternal}
                className='dark:hidden'
            />
            <Image
                src={darkSrc}
                alt="logo"
                width={160}
                height={50}
                style={{ width: 'auto', height: 'auto' }}
                quality={100}
                unoptimized={darkExternal}
                className='dark:block hidden'
            />
        </Link>
    );
};

export default Logo;
