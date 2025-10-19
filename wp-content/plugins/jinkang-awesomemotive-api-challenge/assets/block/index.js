import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import './style.css';
import metadata from '../../block.json';

registerBlockType(metadata.name, {
  ...metadata,
  edit: Edit,
  save: () => null
});
