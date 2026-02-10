'use client'
import Image from 'next/image'
import { Icon } from '@iconify/react/dist/iconify.js'
import { useState } from 'react'
import { DocNavigation } from './DocNavigation'
import { motion } from 'framer-motion'

export const Introduction = () => {
  const [docNavbarOpen, setDocNavbarOpen] = useState(false)
  
  const TechStack = [
    {
      id: '1',
      name: 'Next.js',
      icon: 'logos:nextjs-icon',
      version: '15.1.7',
      description: 'React framework for production',
      color: 'from-gray-700 to-gray-900'
    },
    {
      id: '2',
      name: 'React',
      icon: 'logos:react',
      version: '19.0.0',
      description: 'JavaScript library for building UIs',
      color: 'from-cyan-500 to-blue-600'
    },
    {
      id: '3',
      name: 'TypeScript',
      icon: 'logos:typescript-icon',
      version: '5.6.3',
      description: 'Typed JavaScript at scale',
      color: 'from-blue-600 to-blue-800'
    },
    {
      id: '4',
      name: 'Tailwind CSS',
      icon: 'logos:tailwindcss-icon',
      version: '4.1.4',
      description: 'Utility-first CSS framework',
      color: 'from-cyan-500 to-teal-600'
    },
    {
      id: '5',
      name: 'Framer Motion',
      icon: 'simple-icons:framer',
      version: '11.3.2',
      description: 'Production-ready motion library',
      color: 'from-purple-500 to-pink-600'
    }
  ]

  return (
    <>
      <div id='version' className='md:scroll-m-[180px] scroll-m-28 space-y-8'>
        {docNavbarOpen && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className='fixed inset-0 bg-black/60 backdrop-blur-sm z-40'
            onClick={() => setDocNavbarOpen(false)}
          />
        )}

        <div className='flex items-center justify-between'>
          <div className='space-y-2'>
            <h3 className='text-5xl font-medium text-dark_black dark:text-white'>
              Tech Stack
            </h3>
            <p className='text-dark_black/60 dark:text-white/60'>
              Powered by cutting-edge technologies for modern web development
            </p>
          </div>
          <button
            onClick={() => setDocNavbarOpen(true)}
            className='lg:hidden p-2 rounded-lg bg-purple_blue/10 border border-purple_blue/20 hover:bg-purple_blue/20 transition-colors'
          >
            <Icon icon='carbon:menu' className='text-2xl text-purple_blue' />
          </button>
        </div>

        <div className='grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4'>
          {TechStack.map((tech, index) => (
            <motion.div
              key={tech.id}
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5, delay: index * 0.1 }}
              className='group relative overflow-hidden rounded-xl border border-purple_blue/20 p-6 hover:border-purple_blue/40 transition-all duration-300'
            >
              <div className={`absolute inset-0 bg-gradient-to-br ${tech.color} opacity-0 group-hover:opacity-5 transition-opacity duration-300`} />
              
              <div className='relative z-10 space-y-4'>
                <div className='flex items-center justify-center w-16 h-16 rounded-lg bg-purple_blue/10 group-hover:scale-110 transition-transform duration-300'>
                  <Icon icon={tech.icon} className='w-8 h-8' />
                </div>
                
                <div className='space-y-2'>
                  <h4 className='text-xl font-medium text-dark_black dark:text-white'>{tech.name}</h4>
                  <div className='flex items-center gap-2'>
                    <span className='px-2 py-1 rounded-full bg-purple_blue/10 text-xs font-mono text-purple_blue'>
                      v{tech.version}
                    </span>
                  </div>
                  <p className='text-sm text-dark_black/60 dark:text-white/60 leading-relaxed'>
                    {tech.description}
                  </p>
                </div>
              </div>
            </motion.div>
          ))}
        </div>

        <div className='space-y-6 pt-8'>
          <div className='rounded-xl bg-purple_blue/10 border border-purple_blue/20 p-6'>
            <div className='flex items-start gap-4'>
              <div className='flex-shrink-0 w-12 h-12 rounded-lg bg-purple_blue flex items-center justify-center'>
                <Icon icon='carbon:information' className='w-6 h-6 text-white' />
              </div>
              <div className='space-y-3'>
                <h4 className='text-2xl font-medium text-dark_black dark:text-white'>About FlyingDarkDev</h4>
                <p className='text-dark_black/80 dark:text-white/80 leading-relaxed'>
                  FlyingDarkDev is a cutting-edge development framework designed for building modern, 
                  scalable web applications with exceptional performance and developer experience.
                </p>
                <p className='text-dark_black/80 dark:text-white/80 leading-relaxed'>
                  Our framework leverages the latest technologies and best practices to provide you with 
                  a solid foundation for your next project. Whether you're building a simple landing page 
                  or a complex enterprise application, FlyingDarkDev has you covered.
                </p>
              </div>
            </div>
          </div>

          <div className='grid grid-cols-1 md:grid-cols-3 gap-4'>
            <div className='rounded-xl border border-purple_blue/20 p-6 space-y-3'>
              <div className='flex items-center gap-3'>
                <div className='w-10 h-10 rounded-lg bg-blue/20 flex items-center justify-center'>
                  <Icon icon='carbon:rocket' className='w-5 h-5 text-blue' />
                </div>
                <h5 className='font-medium text-dark_black dark:text-white'>Fast Development</h5>
              </div>
              <p className='text-sm text-dark_black/60 dark:text-white/60'>
                Build applications faster with our optimized development workflow and pre-built components.
              </p>
            </div>

            <div className='rounded-xl border border-purple_blue/20 p-6 space-y-3'>
              <div className='flex items-center gap-3'>
                <div className='w-10 h-10 rounded-lg bg-purple/20 flex items-center justify-center'>
                  <Icon icon='carbon:shield' className='w-5 h-5 text-purple' />
                </div>
                <h5 className='font-medium text-dark_black dark:text-white'>Type Safe</h5>
              </div>
              <p className='text-sm text-dark_black/60 dark:text-white/60'>
                Full TypeScript support ensures type safety and better developer experience.
              </p>
            </div>

            <div className='rounded-xl border border-purple_blue/20 p-6 space-y-3'>
              <div className='flex items-center gap-3'>
                <div className='w-10 h-10 rounded-lg bg-green/20 flex items-center justify-center'>
                  <Icon icon='carbon:leaf' className='w-5 h-5 text-green' />
                </div>
                <h5 className='font-medium text-dark_black dark:text-white'>Performance</h5>
              </div>
              <p className='text-sm text-dark_black/60 dark:text-white/60'>
                Optimized for speed and efficiency with modern web standards and best practices.
              </p>
            </div>
          </div>
        </div>
      </div>

      <motion.div
        initial={{ translateX: '100%' }}
        animate={{ translateX: docNavbarOpen ? '0' : '100%' }}
        transition={{ duration: 0.3, ease: 'easeInOut' }}
        className={`lg:hidden fixed top-0 right-0 h-full w-80 bg-dark_black/95 backdrop-blur-lg shadow-2xl z-50 border-l border-purple_blue/20`}
      >
        <div className='flex items-center justify-between p-6 border-b border-purple_blue/20'>
          <h2 className='text-xl font-medium text-dark_black dark:text-white'>Documentation</h2>
          <button
            onClick={() => setDocNavbarOpen(false)}
            className='p-2 rounded-lg hover:bg-purple_blue/10 transition-colors'
          >
            <Icon icon='carbon:close' className='text-xl text-purple_blue' />
          </button>
        </div>
        <nav className='p-4'>
          <DocNavigation />
        </nav>
      </motion.div>
    </>
  )
}
