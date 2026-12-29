from qiskit_ibm_runtime import QiskitRuntimeService

# ---------------------------------------
# 🔑 Your IBM Quantum API Key
API_KEY = "dWsdHoT4BhmbR31Y8Ist-Y36JXHRkgj2ZJsxeQtCZZ1Y"
# ---------------------------------------

try:
    # Initialize service with just your token
    service = QiskitRuntimeService(token=API_KEY)

    print("\n✅ SUCCESS! Connected to IBM Quantum Runtime.")

    # List all available backends (real devices + simulators)
    print("\nAvailable Backends:")
    for backend in service.backends():
        print(f"- {backend.name()} (status: {backend.status().operational})")

except Exception as e:
    print("\n❌ ERROR connecting to IBM Quantum:")
    print(str(e))



