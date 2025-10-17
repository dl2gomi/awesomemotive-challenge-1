import { useEffect, useState, useMemo } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, Spinner, Notice } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import DataTable from 'react-data-table-component';

const fetchData = async () => {
  const { ajaxUrl, action, nonce } = window.JK_API_CHALLENGE || {};
  const res = await window.fetch(`${ajaxUrl}?action=${action}&_ajax_nonce=${nonce}`);
  const json = await res.json();
  if (json?.success) return json.data;
  throw new Error(json?.data?.message || __('Failed to fetch data', 'jinkang-awesomemotive-api-challenge'));
};

// Custom styles for the DataTable
const customStyles = {
  headRow: {
    style: {
      backgroundColor: '#667eea',
      color: '#ffffff',
      fontSize: '14px',
      fontWeight: '600',
      borderBottom: '2px solid #5568d3',
    },
  },
  headCells: {
    style: {
      color: '#ffffff',
      paddingLeft: '16px',
      paddingRight: '16px',
    },
  },
  rows: {
    style: {
      fontSize: '14px',
      '&:hover': {
        backgroundColor: '#f8f9ff',
        transform: 'scale(1.002)',
        boxShadow: '0 2px 8px rgba(0, 0, 0, 0.08)',
        transition: 'all 0.2s ease',
      },
    },
  },
  cells: {
    style: {
      paddingLeft: '16px',
      paddingRight: '16px',
    },
  },
};

export default function Edit({ attributes, setAttributes }) {
  const { showId, showFname, showLname, showEmail, showDate } = attributes;
  const [data, setData] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchData()
      .then((d) => { setData(d); setError(''); })
      .catch((e) => { setError(e.message); })
      .finally(() => setLoading(false));
  }, []);

  const blockProps = useBlockProps({ className: 'jk-api-table' });

  // Build columns based on visibility settings
  const columns = useMemo(() => {
    const cols = [];
    
    if (showId) {
      cols.push({
        name: data?.headers?.[0] || __('ID', 'jinkang-awesomemotive-api-challenge'),
        selector: row => row.id,
        sortable: true,
        width: '80px',
      });
    }
    
    if (showFname) {
      cols.push({
        name: data?.headers?.[1] || __('First Name', 'jinkang-awesomemotive-api-challenge'),
        selector: row => row.fname,
        sortable: true,
      });
    }
    
    if (showLname) {
      cols.push({
        name: data?.headers?.[2] || __('Last Name', 'jinkang-awesomemotive-api-challenge'),
        selector: row => row.lname,
        sortable: true,
      });
    }
    
    if (showEmail) {
      cols.push({
        name: data?.headers?.[3] || __('Email', 'jinkang-awesomemotive-api-challenge'),
        selector: row => row.email,
        sortable: true,
        cell: row => <a href={`mailto:${row.email}`} style={{ color: '#3b82f6' }}>{row.email}</a>,
      });
    }
    
    if (showDate) {
      cols.push({
        name: data?.headers?.[4] || __('Date', 'jinkang-awesomemotive-api-challenge'),
        selector: row => row.date,
        sortable: true,
      });
    }
    
    return cols;
  }, [showId, showFname, showLname, showEmail, showDate, data]);

  return (
    <div {...blockProps}>
      <InspectorControls>
        <PanelBody title={__('Column Visibility', 'jinkang-awesomemotive-api-challenge')} initialOpen>
          <p style={{ marginBottom: '12px', fontSize: '13px', color: '#6b7280' }}>
            {__('Toggle which columns to display in the table.', 'jinkang-awesomemotive-api-challenge')}
          </p>
          <ToggleControl 
            label={__('Show ID', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!showId} 
            onChange={(v) => setAttributes({ showId: !!v })} 
          />
          <ToggleControl 
            label={__('Show First Name', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!showFname} 
            onChange={(v) => setAttributes({ showFname: !!v })} 
          />
          <ToggleControl 
            label={__('Show Last Name', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!showLname} 
            onChange={(v) => setAttributes({ showLname: !!v })} 
          />
          <ToggleControl 
            label={__('Show Email', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!showEmail} 
            onChange={(v) => setAttributes({ showEmail: !!v })} 
          />
          <ToggleControl 
            label={__('Show Date', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!showDate} 
            onChange={(v) => setAttributes({ showDate: !!v })} 
          />
        </PanelBody>
      </InspectorControls>

      {loading && <div style={{ textAlign: 'center', padding: '40px' }}><Spinner /></div>}
      {error && <Notice status="error" isDismissible={false}>{error}</Notice>}

      {data && columns.length > 0 && (
        <div style={{ marginTop: '20px' }}>
          {data.title && <h3 style={{ marginBottom: '16px', color: '#1f2937' }}>{data.title}</h3>}
          <DataTable
            columns={columns}
            data={data.rows || []}
            pagination
            paginationPerPage={10}
            paginationRowsPerPageOptions={[10, 20, 50]}
            highlightOnHover
            pointerOnHover
            customStyles={customStyles}
            responsive
            dense
          />
        </div>
      )}
      
      {data && columns.length === 0 && (
        <Notice status="warning" isDismissible={false}>
          {__('Please enable at least one column in the block settings.', 'jinkang-awesomemotive-api-challenge')}
        </Notice>
      )}
    </div>
  );
}
