import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';
import isExtensionEnabled from 'flarum/admin/utils/isExtensionEnabled';

const trans = (key: string) => app.translator.trans(`datlechin-more-discussions.admin.settings.${key}`);

export default [
  new Extend.Admin()
    .setting(() => ({
      setting: 'datlechin-more-discussions.block_name',
      label: trans('block_name_label'),
      help: trans('block_name_help'),
      type: 'text',
    }))
    .setting(() => ({
      setting: 'datlechin-more-discussions.discussion_limit',
      label: trans('discussion_limit_label'),
      help: trans('discussion_limit_help'),
      type: 'number',
      min: 1,
    }))
    .setting(() => ({
      setting: 'datlechin-more-discussions.filter_by',
      label: trans('filter_by_label'),
      help: trans('filter_by_help'),
      type: 'select',
      options: {
        '': trans('filter_dropdown.latest'),
        '-commentCount': trans('filter_dropdown.top'),
        '-createdAt': trans('filter_dropdown.newest'),
        createdAt: trans('filter_dropdown.oldest'),
        ...(isExtensionEnabled('fof-gamification') && {
          '-hotness': trans('filter_dropdown.hot'),
          '-votes': trans('filter_dropdown.votes'),
        }),
      },
      default: '',
    }))
    .setting(() => ({
      setting: 'datlechin-more-discussions.is_related',
      label: trans('discussion_related_label'),
      help: trans('discussion_related_help'),
      type: 'boolean',
    })),
];
