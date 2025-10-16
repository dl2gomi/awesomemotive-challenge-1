import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import './style.css';

registerBlockType('jinkang/awesomemotive-api-challenge-table', {
  edit: Edit,
  save: () => null
});
