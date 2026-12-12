import type { CollectionConfig } from 'payload'

import {
  BlocksFeature,
  FixedToolbarFeature,
  HeadingFeature,
  HorizontalRuleFeature,
  InlineToolbarFeature,
  lexicalEditor,
} from '@payloadcms/richtext-lexical'

import { authenticated } from '../access/authenticated'
import { authenticatedOrPublished } from '../access/authenticatedOrPublished'
import { Banner } from '../blocks/Banner/config'
import { Code } from '../blocks/Code/config'
import { MediaBlock } from '../blocks/MediaBlock/config'
import { slugifyLocalized } from '../fields/slugifyLocalized'

import {
  MetaDescriptionField,
  MetaImageField,
  MetaTitleField,
  OverviewField,
  PreviewField,
} from '@payloadcms/plugin-seo/fields'
import { slugField } from 'payload'

export const Projects: CollectionConfig = {
  slug: 'projects',
  access: {
    create: authenticated,
    delete: authenticated,
    read: authenticatedOrPublished,
    update: authenticated,
  },
  defaultPopulate: {
    title: true,
    slug: true,
    summary: true,
  },
  admin: {
    defaultColumns: ['title', 'slug', 'featured', 'updatedAt'],
    useAsTitle: 'title',
  },
  fields: [
    {
      name: 'title',
      type: 'text',
      localized: true,
      required: true,
    },
    {
      type: 'tabs',
      tabs: [
        {
          fields: [
            {
              name: 'summary',
              type: 'textarea',
              localized: true,
              admin: {
                description: 'Short summary for cards & SEO (±150 chars)',
              },
              required: true,
            },
            {
              name: 'description',
              type: 'richText',
              editor: lexicalEditor({
                features: ({ rootFeatures }) => {
                  return [
                    ...rootFeatures,
                    HeadingFeature({ enabledHeadingSizes: ['h1', 'h2', 'h3', 'h4'] }),
                    BlocksFeature({ blocks: [Banner, Code, MediaBlock] }),
                    FixedToolbarFeature(),
                    InlineToolbarFeature(),
                    HorizontalRuleFeature(),
                  ]
                },
              }),
              label: 'Case study',
              localized: true,
            },
            {
              name: 'highlights',
              type: 'array',
              admin: {
                description: '3-5 bullet achievements, e.g. "PageSpeed 42 → 95"',
              },
              fields: [
                {
                  name: 'highlight',
                  type: 'text',
                  localized: true,
                  required: true,
                },
              ],
            },
          ],
          label: 'Content',
        },
        {
          fields: [
            {
              name: 'cover',
              type: 'upload',
              relationTo: 'media',
              required: true,
            },
            {
              name: 'gallery',
              type: 'array',
              fields: [
                {
                  name: 'image',
                  type: 'upload',
                  relationTo: 'media',
                  required: true,
                },
              ],
            },
            {
              name: 'techStack',
              type: 'relationship',
              hasMany: true,
              relationTo: 'skills',
            },
            {
              name: 'role',
              type: 'text',
              localized: true,
              admin: {
                description: 'Your role, e.g. "Fullstack Developer"',
              },
            },
            {
              name: 'year',
              type: 'number',
              admin: {
                position: 'sidebar',
              },
            },
            {
              name: 'demoUrl',
              type: 'text',
            },
            {
              name: 'githubUrl',
              type: 'text',
            },
            {
              name: 'featured',
              type: 'checkbox',
              admin: {
                description: 'Show on the homepage',
                position: 'sidebar',
              },
              defaultValue: false,
            },
            {
              name: 'order',
              type: 'number',
              admin: {
                description: 'Lower numbers show first',
                position: 'sidebar',
              },
              defaultValue: 0,
            },
          ],
          label: 'Project details',
        },
        {
          name: 'meta',
          label: 'SEO',
          fields: [
            OverviewField({
              titlePath: 'meta.title',
              descriptionPath: 'meta.description',
              imagePath: 'meta.image',
            }),
            MetaTitleField({
              hasGenerateFn: true,
            }),
            MetaImageField({
              relationTo: 'media',
            }),
            MetaDescriptionField({}),
            PreviewField({
              hasGenerateFn: true,
              titlePath: 'meta.title',
              descriptionPath: 'meta.description',
            }),
          ],
        },
      ],
    },
    slugField({ slugify: slugifyLocalized }),
  ],
  versions: {
    drafts: {
      autosave: {
        interval: 100,
      },
      schedulePublish: true,
    },
    maxPerDoc: 50,
  },
}
