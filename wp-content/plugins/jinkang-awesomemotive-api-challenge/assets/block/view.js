/**
 * Frontend React view for API Challenge Table block
 */
import { createRoot } from '@wordpress/element';
import { useEffect, useState, useMemo } from '@wordpress/element';
import DataTable from 'react-data-table-component';

const fetchData = async () => {
  const { ajaxUrl, action, nonce } = window.JK_API_CHALLENGE || {};
  
  if (!ajaxUrl || !action) {
    throw new Error('Configuration error: AJAX endpoint not available.');
  }

  const res = await fetch(`${ajaxUrl}?action=${action}&_ajax_nonce=${nonce}`);
  const json = await res.json();

  if (!json?.success) {
    throw new Error(json?.data?.message || 'Failed to fetch data');
  }

  return json.data;
};

// Same custom styles as editor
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

function FrontendTable({ attributes }) {
  const { showId, showFname, showLname, showEmail, showDate } = attributes;
  const [data, setData] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchData()
      .then((d) => { setData(d); setError(null); })
      .catch((e) => { setError(e.message); })
      .finally(() => setLoading(false));
  }, []);

  // Build columns based on visibility settings
  const columns = useMemo(() => {
    const cols = [];
    
    if (showId) {
      cols.push({
        name: data?.headers?.[0] || 'ID',
        selector: row => row.id,
        sortable: true,
        width: '80px',
      });
    }
    
    if (showFname) {
      cols.push({
        name: data?.headers?.[1] || 'First Name',
        selector: row => row.fname,
        sortable: true,
      });
    }
    
    if (showLname) {
      cols.push({
        name: data?.headers?.[2] || 'Last Name',
        selector: row => row.lname,
        sortable: true,
      });
    }
    
    if (showEmail) {
      cols.push({
        name: data?.headers?.[3] || 'Email',
        selector: row => row.email,
        sortable: true,
        cell: row => <a href={`mailto:${row.email}`} style={{ color: '#3b82f6' }}>{row.email}</a>,
      });
    }
    
    if (showDate) {
      cols.push({
        name: data?.headers?.[4] || 'Date',
        selector: row => row.date,
        sortable: true,
      });
    }
    
    return cols;
  }, [showId, showFname, showLname, showEmail, showDate, data]);

  if (loading) {
    return (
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
        <p style={{ color: '#6b7280', margin: 0 }}>Loading data...</p>
      </div>
    );
  }

  if (error) {
    return (
      <div style={{ 
        padding: '20px', 
        backgroundColor: '#fee2e2', 
        border: '1px solid #fecaca', 
        borderRadius: '8px',
        color: '#991b1b'
      }}>
        <strong>Error:</strong> {error}
      </div>
    );
  }

  if (!data || columns.length === 0) {
    return (
      <div style={{ 
        padding: '40px', 
        textAlign: 'center', 
        backgroundColor: '#f9fafb', 
        border: '2px dashed #e5e7eb',
        borderRadius: '8px'
      }}>
        <p style={{ color: '#6b7280', margin: 0 }}>No data available</p>
      </div>
    );
  }

  return (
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
  );
}

// Initialize all blocks on page load
const initBlocks = () => {
  const blocks = document.querySelectorAll('.wp-block-jinkang-api-challenge-table');
  
  blocks.forEach(block => {
    try {
      const attributes = JSON.parse(block.dataset.attributes || '{}');
      const root = createRoot(block);
      root.render(<FrontendTable attributes={attributes} />);
    } catch (error) {
      console.error('Error initializing block:', error);
      block.innerHTML = '<p style="color: red;">Error loading block</p>';
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initBlocks);
} else {
  initBlocks();
}
