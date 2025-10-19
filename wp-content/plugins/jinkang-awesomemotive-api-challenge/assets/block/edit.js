import { useEffect, useState, useMemo, createRoot, Fragment } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, Spinner, Notice, ColorPalette } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import DataTable from 'react-data-table-component';
import { StyleSheetManager } from 'styled-components';

const fetchData = async (signal) => {
  const config = window.JK_API_CHALLENGE || {};

  if (!config.ajaxUrl || !config.action) {
    throw new Error(__('Configuration error: AJAX endpoint not available', 'jinkang-awesomemotive-api-challenge'));
  }

  const { ajaxUrl, action, nonce } = config;
  const url = `${ajaxUrl}?action=${action}&_ajax_nonce=${nonce}`;

  try {
    const res = await window.fetch(url, { signal });
    if (!res.ok) {
      throw new Error(__('Failed to fetch data', 'jinkang-awesomemotive-api-challenge'));
    }
    const json = await res.json();
    if (json?.success) return json.data;
    throw new Error(json?.data?.message || __('Failed to fetch data', 'jinkang-awesomemotive-api-challenge'));
  } catch (e) {
    if (e?.name === 'AbortError') {
      // Swallow abort errors
      throw e;
    }
    throw new Error(e?.message || __('Failed to fetch data', 'jinkang-awesomemotive-api-challenge'));
  }
};

// Base styles for the DataTable
const customStyles = {
  headRow: {
    style: {
      backgroundColor: '#667eea',
      color: '#ffffff',
      fontSize: '14px',
      fontWeight: '600',
      borderBottom: '2px solid #5568d3',
      minHeight: '52px',
    },
  },
  headCells: {
    style: {
      color: '#ffffff',
      paddingLeft: '16px',
      paddingRight: '16px',
      fontSize: '13px',
      fontWeight: '600',
    },
  },
  rows: {
    style: {
      fontSize: '14px',
      minHeight: '48px',
      '&:hover': {
        backgroundColor: '#f8f9ff',
        cursor: 'pointer',
      },
    },
    highlightOnHoverStyle: {
      backgroundColor: '#f8f9ff',
      borderBottomColor: '#FFFFFF',
      outline: '1px solid #FFFFFF',
    },
  },
  cells: {
    style: {
      paddingLeft: '16px',
      paddingRight: '16px',
    },
  },
  pagination: {
    style: {
      borderTop: '1px solid #e5e7eb',
      minHeight: '56px',
    },
  },
};

// Shared Table Component for both editor and frontend
function TableComponent({ attributes, isEditor = false }) {
  const { showId, showFname, showLname, showEmail, showDate, headerBg, headerFg } = attributes;
  const [data, setData] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(true);
  const [styleTarget, setStyleTarget] = useState(null);

  useEffect(() => {
    let isMounted = true;
    const controller = new AbortController();
    setLoading(true);
    fetchData(controller.signal)
      .then((d) => { if (isMounted) { setData(d); setError(''); } })
      .catch((e) => { if (isMounted && e?.name !== 'AbortError') { setError(e.message); } })
      .finally(() => { if (isMounted) setLoading(false); });
    return () => {
      isMounted = false;
      controller.abort();
    };
  }, []);

  useEffect(() => {
    if (isEditor) {
      // Find Gutenberg editor iframe dynamically
      const iframe = document.querySelector('.block-editor-block-preview__content iframe') ||
                     document.querySelector('.editor-styles-wrapper iframe') ||
                     document.querySelector('.block-editor iframe');

      if (iframe?.contentDocument?.head) {
        setStyleTarget(iframe.contentDocument.head);
      } else {
        // fallback if no iframe found
        setStyleTarget(document.head);
      }
    }
  }, [isEditor]);

  const mergedStyles = useMemo(() => {
    const bg = headerBg || '#667eea';
    const fg = headerFg || '#ffffff';
    // Compute border as a slightly darker shade of bg (fallback simple approach)
    const border = (() => {
      try {
        const hex = bg.replace('#','');
        if (hex.length === 6) {
          const r = Math.max(0, parseInt(hex.slice(0,2), 16) - 20);
          const g = Math.max(0, parseInt(hex.slice(2,4), 16) - 20);
          const b = Math.max(0, parseInt(hex.slice(4,6), 16) - 20);
          const toHex = (n) => n.toString(16).padStart(2, '0');
          return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
        }
      } catch(_) {}
      return '#5568d3';
    })();

    return {
      ...customStyles,
      headRow: {
        style: {
          ...customStyles.headRow.style,
          backgroundColor: bg,
          color: fg,
          borderBottom: `2px solid ${border}`,
        }
      },
      headCells: {
        style: {
          ...customStyles.headCells.style,
          color: fg,
        }
      }
    };
  }, [headerBg, headerFg]);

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

  if (loading) {
    return isEditor ? (
      <div style={{ textAlign: 'center', padding: '40px' }}><Spinner /></div>
    ) : (
      <div style={{ textAlign: 'center', padding: '60px 20px' }}>
        <div style={{ 
          width: '48px', 
          height: '48px', 
          margin: '0 auto 20px', 
          border: '4px solid #e5e7eb',
          borderTopColor: '#667eea',
          borderRadius: '50%',
          animation: 'spin 0.8s linear infinite'
        }}></div>
        <p style={{ color: '#6b7280', margin: 0 }}>{__('Loading data...', 'jinkang-awesomemotive-api-challenge')}</p>
      </div>
    );
  }

  if (error) {
    return isEditor ? (
      <Notice status="error" isDismissible={false}>{error}</Notice>
    ) : (
      <div style={{ 
        padding: '20px', 
        backgroundColor: '#fee2e2', 
        border: '1px solid #fecaca', 
        borderRadius: '8px',
        color: '#991b1b'
      }}>
        <strong>{__('Error:', 'jinkang-awesomemotive-api-challenge')}</strong> {error}
      </div>
    );
  }

  if (!data || columns.length === 0) {
    const msg = isEditor 
      ? __('Please enable at least one column in the block settings.', 'jinkang-awesomemotive-api-challenge')
      : __('No data available', 'jinkang-awesomemotive-api-challenge');
    return isEditor ? (
      <Notice status="warning" isDismissible={false}>{msg}</Notice>
    ) : (
      <div style={{ 
        padding: '40px', 
        textAlign: 'center', 
        backgroundColor: '#f9fafb', 
        border: '2px dashed #e5e7eb',
        borderRadius: '8px'
      }}>
        <p style={{ color: '#6b7280', margin: 0 }}>{msg}</p>
      </div>
    );
  }

  return (
    <div style={{ marginTop: '20px' }}>
      {data.title && <h3 style={{ marginBottom: '16px', color: '#1f2937' }}>{data.title}</h3>}
  
      {/* Choose correct target: iframe head in editor, normal document head in frontend */}
      <StyleSheetManager target={isEditor ? styleTarget || document.head : document.head}>
        <DataTable
          columns={columns}
          data={data.rows || []}
          pagination
          paginationPerPage={10}
          paginationRowsPerPageOptions={[2, 10, 20, 50]}
          highlightOnHover
          pointerOnHover
          customStyles={mergedStyles}
          responsive
          dense
        />
      </StyleSheetManager>
    </div>
  );
}

// Editor Component
export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps({ className: 'jk-api-table' });

  return (
    <Fragment>
      <InspectorControls>
        <PanelBody title={__('Column Visibility', 'jinkang-awesomemotive-api-challenge')} initialOpen>
          <p style={{ marginBottom: '12px', fontSize: '13px', color: '#6b7280' }}>
            {__('Toggle which columns to display in the table.', 'jinkang-awesomemotive-api-challenge')}
          </p>
          <ToggleControl 
            label={__('Show ID', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!attributes.showId} 
            onChange={(v) => setAttributes({ showId: !!v })} 
          />
          <ToggleControl 
            label={__('Show First Name', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!attributes.showFname} 
            onChange={(v) => setAttributes({ showFname: !!v })} 
          />
          <ToggleControl 
            label={__('Show Last Name', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!attributes.showLname} 
            onChange={(v) => setAttributes({ showLname: !!v })} 
          />
          <ToggleControl 
            label={__('Show Email', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!attributes.showEmail} 
            onChange={(v) => setAttributes({ showEmail: !!v })} 
          />
          <ToggleControl 
            label={__('Show Date', 'jinkang-awesomemotive-api-challenge')} 
            checked={!!attributes.showDate} 
            onChange={(v) => setAttributes({ showDate: !!v })} 
          />
        </PanelBody>
        <PanelBody title={__('Styles', 'jinkang-awesomemotive-api-challenge')} initialOpen={false}>
          <p style={{ marginBottom: '8px', fontSize: '13px', color: '#6b7280' }}>
            {__('Header background', 'jinkang-awesomemotive-api-challenge')}
          </p>
          <ColorPalette
            value={attributes.headerBg}
            onChange={(color) => setAttributes({ headerBg: color || '#667eea' })}
            enableAlpha={false}
          />
          <p style={{ margin: '12px 0 8px', fontSize: '13px', color: '#6b7280' }}>
            {__('Header text', 'jinkang-awesomemotive-api-challenge')}
          </p>
          <ColorPalette
            value={attributes.headerFg}
            onChange={(color) => setAttributes({ headerFg: color || '#ffffff' })}
            enableAlpha={false}
          />
        </PanelBody>
      </InspectorControls>

      <div {...blockProps}>
        <TableComponent attributes={attributes} isEditor={true} />
      </div>
    </Fragment>
  );
}

// Frontend initialization (only run on frontend, not in editor)
if (typeof window !== 'undefined') {
  const initFrontend = () => {
    // Don't run in editor context
    if (document.body.classList.contains('block-editor-page')) {
      return;
    }
    
    const blocks = document.querySelectorAll('.wp-block-jinkang-api-challenge-table[data-attributes]');
    blocks.forEach(block => {
      // Skip if already initialized
      if (block.dataset.initialized) {
        return;
      }
      
      try {
        const attributes = JSON.parse(block.dataset.attributes || '{}');
        const root = createRoot(block);
        root.render(<TableComponent attributes={attributes} isEditor={false} />);
        block.dataset.initialized = 'true';
      } catch (error) {
        console.error('Error initializing block:', error);
        const errorMsg = __('Error loading block', 'jinkang-awesomemotive-api-challenge');
        block.innerHTML = `<p style="color: red;">${errorMsg}</p>`;
      }
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFrontend);
  } else {
    // Run immediately if DOM is ready, or wait a bit for React to render
    setTimeout(initFrontend, 100);
  }
}
