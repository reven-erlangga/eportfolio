import type { GlobalConfig } from 'payload'

export const SiteSettings: GlobalConfig = {
  slug: 'site-settings',
  access: {
    read: () => true,
  },
  fields: [
    {
      name: 'siteName',
      type: 'text',
      required: true,
    },
    {
      name: 'role',
      type: 'text',
      localized: true,
      admin: {
        description: 'e.g. "Fullstack Developer"',
      },
    },
    {
      name: 'tagline',
      type: 'textarea',
      localized: true,
    },
    {
      name: 'email',
      type: 'email',
    },
    {
      name: 'location',
      type: 'text',
      localized: true,
    },
    {
      name: 'availableForWork',
      type: 'checkbox',
      defaultValue: true,
    },
    {
      name: 'availableText',
      type: 'text',
      localized: true,
      admin: {
        condition: (_, siblingData) => siblingData?.availableForWork,
        description: 'e.g. "Open for freelance"',
      },
    },
    {
      name: 'socials',
      type: 'array',
      fields: [
        {
          name: 'platform',
          type: 'select',
          options: [
            { label: 'GitHub', value: 'github' },
            { label: 'LinkedIn', value: 'linkedin' },
            { label: 'Twitter / X', value: 'twitter' },
            { label: 'Instagram', value: 'instagram' },
            { label: 'YouTube', value: 'youtube' },
            { label: 'Dribbble', value: 'dribbble' },
            { label: 'Website', value: 'website' },
          ],
          required: true,
        },
        {
          name: 'url',
          type: 'text',
          required: true,
        },
      ],
    },
    {
      name: 'cvFile',
      type: 'upload',
      relationTo: 'media',
      admin: {
        description: 'PDF CV for the download button',
      },
    },
    {
      name: 'favicon',
      type: 'upload',
      relationTo: 'media',
    },
    {
      name: 'defaultOGImage',
      type: 'upload',
      relationTo: 'media',
    },
  ],
}
