import { ColorConfiguration } from "./ColorConfiguraion";
import { LogoConfiguration } from "./LogoConfiguration";
import { TypographyConfiguration } from "./TypographyConfiguration";
import { Icon } from '@iconify/react/dist/iconify.js';

export const Configuration = () => {
  return (
    <div className="pb-10 md:scroll-m-[130px] scroll-m-28" id="configuration">
      <div className="space-y-8">
        <div className="space-y-2">
          <h3 className="text-5xl font-medium text-dark_black dark:text-white">
            Configuration
          </h3>
          <p className="text-dark_black/60 dark:text-white/60">
            Customize your FlyingDarkDev application to match your brand
          </p>
        </div>

        <div className="rounded-xl bg-purple_blue/10 border border-purple_blue/20 p-6">
          <div className="flex items-start gap-4">
            <div className="flex-shrink-0 w-12 h-12 rounded-lg bg-purple_blue flex items-center justify-center">
              <Icon icon="carbon:settings" className="w-6 h-6 text-white" />
            </div>
            <div className="space-y-3">
              <h4 className="text-2xl font-medium text-dark_black dark:text-white">Customization Guide</h4>
              <p className="text-dark_black/80 dark:text-white/80 leading-relaxed">
                FlyingDarkDev is built with customization in mind. Easily modify colors, typography, 
                logos, and more to create a unique experience that matches your brand identity.
              </p>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div className="flex items-center gap-2">
                  <Icon icon="carbon:color-palette" className="w-4 h-4 text-purple_blue" />
                  <span className="text-sm text-dark_black/60 dark:text-white/60">Color Themes</span>
                </div>
                <div className="flex items-center gap-2">
                  <Icon icon="carbon:text-font" className="w-4 h-4 text-purple" />
                  <span className="text-sm text-dark_black/60 dark:text-white/60">Typography</span>
                </div>
                <div className="flex items-center gap-2">
                  <Icon icon="carbon:logo" className="w-4 h-4 text-pink" />
                  <span className="text-sm text-dark_black/60 dark:text-white/60">Brand Assets</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="space-y-8">
          <ColorConfiguration />
          <TypographyConfiguration />
          <LogoConfiguration />
        </div>
      </div>
    </div>
  );
};
