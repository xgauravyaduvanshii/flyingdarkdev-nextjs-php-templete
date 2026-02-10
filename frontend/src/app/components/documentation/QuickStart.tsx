'use client'
import { useState } from 'react'
import { Icon } from '@iconify/react/dist/iconify.js'
import { motion } from 'framer-motion'

export const QuickStart = () => {
  const [copiedCommand, setCopiedCommand] = useState<string | null>(null)

  const copyToClipboard = async (command: string) => {
    try {
      await navigator.clipboard.writeText(command)
      setCopiedCommand(command)
      setTimeout(() => setCopiedCommand(null), 2000)
    } catch (err) {
      console.error('Failed to copy:', err)
    }
  }

  const CodeBlock = ({ command, language = 'bash' }: { command: string; language?: string }) => (
    <div className="relative group">
      <div className="absolute inset-0 bg-purple_blue/5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
      <div className="relative bg-dark_black/80 border border-purple_blue/20 rounded-lg p-4 font-mono text-sm">
        <div className="flex items-center justify-between mb-2">
          <div className="flex items-center gap-2">
            <div className="w-3 h-3 rounded-full bg-red-500" />
            <div className="w-3 h-3 rounded-full bg-yellow_gradient" />
            <div className="w-3 h-3 rounded-full bg-green" />
          </div>
          <button
            onClick={() => copyToClipboard(command)}
            className="p-1 rounded hover:bg-purple_blue/10 transition-colors"
          >
            <Icon 
              icon={copiedCommand === command ? "carbon:checkmark" : "carbon:copy"} 
              className={`w-4 h-4 ${copiedCommand === command ? "text-green" : "text-purple_blue"}`} 
            />
          </button>
        </div>
        <pre className="text-dark_black/80 dark:text-white/80">
          <code>
            {command.split('\n').map((line, index) => (
              <div key={index}>
                <span className="text-purple_blue/60">$ </span>
                <span className={line.startsWith('cd') || line.includes('install') ? "text-purple_blue" : "text-dark_black/80 dark:text-white/80"}>
                  {line}
                </span>
              </div>
            ))}
          </code>
        </pre>
      </div>
    </div>
  )

  const steps = [
    {
      id: 1,
      title: "Prerequisites",
      icon: "carbon:skill-level-basic",
      description: "Ensure you have the required tools installed",
      content: (
        <div className="space-y-4">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-green/20 flex items-center justify-center">
              <Icon icon="carbon:checkmark-filled" className="w-4 h-4 text-green" />
            </div>
            <span className="text-dark_black/80 dark:text-white/80">Node.js 20+ or higher</span>
          </div>
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-green/20 flex items-center justify-center">
              <Icon icon="carbon:checkmark-filled" className="w-4 h-4 text-green" />
            </div>
            <span className="text-dark_black/80 dark:text-white/80">npm 10+ or yarn 1.22+</span>
          </div>
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-green/20 flex items-center justify-center">
              <Icon icon="carbon:checkmark-filled" className="w-4 h-4 text-green" />
            </div>
            <span className="text-dark_black/80 dark:text-white/80">Git for version control</span>
          </div>
        </div>
      )
    },
    {
      id: 2,
      title: "Installation",
      icon: "carbon:download",
      description: "Clone and install dependencies",
      content: (
        <div className="space-y-4">
          <div>
            <h5 className="text-dark_black dark:text-white font-medium mb-3 flex items-center gap-2">
              <Icon icon="simple-icons:npm" className="w-5 h-5 text-red-500" />
              Using npm
            </h5>
            <CodeBlock command="cd flyingdarkdev-project\nnpm install" />
          </div>
          
          <div>
            <h5 className="text-dark_black dark:text-white font-medium mb-3 flex items-center gap-2">
              <Icon icon="simple-icons:yarn" className="w-5 h-5 text-blue" />
              Using yarn
            </h5>
            <CodeBlock command="cd flyingdarkdev-project\nyarn install" />
          </div>
        </div>
      )
    },
    {
      id: 3,
      title: "Development",
      icon: "carbon:rocket",
      description: "Start the development server",
      content: (
        <div className="space-y-4">
          <p className="text-dark_black/80 dark:text-white/80">
            Launch the development server to see your application in action:
          </p>
          
          <CodeBlock command="npm run dev" />
          
          <div className="rounded-lg bg-purple_blue/10 border border-purple_blue/20 p-4">
            <div className="flex items-center gap-2 mb-2">
              <Icon icon="carbon:information" className="w-4 h-4 text-purple_blue" />
              <span className="text-sm font-medium text-dark_black dark:text-white">Server Output</span>
            </div>
            <pre className="text-xs text-dark_black/60 dark:text-white/60 font-mono">
{`> flyingdarkdev@2.0.0 dev
> next dev

- Ready in 3.2s
- Local:    http://localhost:3000
- Network:  http://192.168.1.100:3000`}
            </pre>
          </div>
          
          <p className="text-dark_black/80 dark:text-white/80">
            Open <span className="text-purple_blue font-mono">http://localhost:3000</span> in your browser 
            to view your FlyingDarkDev application.
          </p>
        </div>
      )
    },
    {
      id: 4,
      title: "Build & Deploy",
      icon: "carbon:cloud-upload",
      description: "Prepare your application for production",
      content: (
        <div className="space-y-4">
          <p className="text-dark_black/80 dark:text-white/80">
            Build your application for production deployment:
          </p>
          
          <CodeBlock command="npm run build" />
          
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div className="rounded-lg bg-purple_blue/10 border border-purple_blue/20 p-4">
              <div className="flex items-center gap-2 mb-2">
                <Icon icon="carbon:chart-average" className="w-4 h-4 text-green" />
                <span className="text-sm font-medium text-dark_black dark:text-white">Production Ready</span>
              </div>
              <p className="text-xs text-dark_black/60 dark:text-white/60">
                Optimized bundle with tree-shaking and code splitting
              </p>
            </div>
            
            <div className="rounded-lg bg-purple_blue/10 border border-purple_blue/20 p-4">
              <div className="flex items-center gap-2 mb-2">
                <Icon icon="carbon:cloud" className="w-4 h-4 text-blue" />
                <span className="text-sm font-medium text-dark_black dark:text-white">Deploy Anywhere</span>
              </div>
              <p className="text-xs text-dark_black/60 dark:text-white/60">
                Vercel, Netlify, AWS, or your own server
              </p>
            </div>
          </div>
          
          <div className="rounded-xl bg-purple_blue/10 border border-purple_blue/20 p-4">
            <div className="flex items-center gap-3">
              <Icon icon="carbon:checkmark-filled" className="w-6 h-6 text-green" />
              <div>
                <h5 className="text-dark_black dark:text-white font-medium">🎉 Congratulations!</h5>
                <p className="text-sm text-dark_black/80 dark:text-white/80">
                  Your FlyingDarkDev application is now ready for deployment.
                </p>
              </div>
            </div>
          </div>
        </div>
      )
    }
  ]

  return (
    <div className="pb-10 md:scroll-m-[130px] scroll-m-28" id="start">
      <div className="space-y-8">
        <div className="space-y-2">
          <h3 className="text-5xl font-medium text-dark_black dark:text-white">
            Quick Start
          </h3>
          <p className="text-dark_black/60 dark:text-white/60">
            Get up and running with FlyingDarkDev in minutes
          </p>
        </div>

        <div className="space-y-6">
          {steps.map((step, index) => (
            <motion.div
              key={step.id}
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5, delay: index * 0.1 }}
              className="rounded-xl border border-purple_blue/20 overflow-hidden"
            >
              <div className="p-6 border-b border-purple_blue/10">
                <div className="flex items-start gap-4">
                  <div className="flex-shrink-0 w-12 h-12 rounded-xl bg-purple_blue flex items-center justify-center">
                    <Icon icon={step.icon} className="w-6 h-6 text-white" />
                  </div>
                  <div className="flex-1">
                    <div className="flex items-center gap-3 mb-2">
                      <span className="w-8 h-8 rounded-full bg-purple_blue/20 flex items-center justify-center text-sm font-medium text-purple_blue">
                        {step.id}
                      </span>
                      <h4 className="text-xl font-medium text-dark_black dark:text-white">{step.title}</h4>
                    </div>
                    <p className="text-dark_black/60 dark:text-white/60">{step.description}</p>
                  </div>
                </div>
              </div>
              
              <div className="p-6">
                {step.content}
              </div>
            </motion.div>
          ))}
        </div>
      </div>
    </div>
  )
}