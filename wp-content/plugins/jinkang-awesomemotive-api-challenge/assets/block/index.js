import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import './style.css';

registerBlockType('jinkang/api-challenge-table', {
  edit: Edit,
  save: () => null
});
